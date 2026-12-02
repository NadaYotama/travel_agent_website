<?php

namespace App\Http\Controllers\User;

use App\Actions\Booking\CancelBookingAction;
use App\Actions\Booking\CreateBookingAction;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Promo;
use App\Models\TourPackage;
use App\Services\MidtransPaymentService;
use App\Support\BookingPriceCalculator;
use Barryvdh\DomPDF\Facade\Pdf;
use DomainException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = BookingStatus::tryFrom($request->string('status')->toString());
        $bookings = $request->user()->bookings()
            ->with('tourPackage:id,title,slug,start_date,end_date')
            ->when($status, fn ($query) => $query->where('status', $status->value))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('User.bookings.index', [
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
            'selectedStatus' => $status,
        ]);
    }

    /** Form pemesanan untuk sebuah paket. */
    public function create(TourPackage $package): View|RedirectResponse
    {
        $this->authorize('view', $package);

        if ($package->quota < 1 || ! $package->start_date || $package->start_date->isPast()) {
            return redirect()->route('user.packages.show', $package->slug)
                ->with('error', 'Paket ini tidak dapat dipesan.');
        }

        $promos = Promo::query()
            ->whereDate('valid_until', '>=', now()->toDateString())
            ->withCount(['bookings as used_count' => fn ($query) => $query->where('status', '!=', BookingStatus::CANCELLED->value)])
            ->orderBy('valid_until')
            ->get()
            ->filter(fn (Promo $promo) => $promo->used_count < $promo->quota);

        return view('User.bookings.create', compact('package', 'promos'));
    }

    public function store(
        StoreBookingRequest $request,
        TourPackage $package,
        CreateBookingAction $action,
        BookingPriceCalculator $priceCalculator
    ): RedirectResponse {
        $this->authorize('view', $package);

        if (! $package->is_bookable) {
            return back()->withInput()->withErrors(['booking' => 'Paket ini sudah tidak dapat dipesan.']);
        }

        $data = $request->validated();
        $data['total_participants'] = count($data['participants']);

        try {
            $booking = $action->execute($request->user(), $package, $data, $priceCalculator);
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }

        return redirect()->route('user.payments.create', $booking->code)
            ->with('success', 'Booking berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function show(Request $request, Booking $booking, MidtransPaymentService $midtrans): View
    {
        $this->authorize('view', $booking);

        if ($request->query('payment') === 'success') {
            $pendingPayments = Payment::query()
                ->where('booking_id', $booking->id)
                ->where('method', 'midtrans_snap')
                ->where('status', PaymentStatus::PENDING->value)
                ->get();

            foreach ($pendingPayments as $payment) {
                try {
                    $midtrans->syncPendingPaymentStatus($payment);
                } catch (\Exception $exception) {
                    Log::warning('Unable to synchronize successful customer payment with Midtrans.', [
                        'payment_id' => $payment->id,
                        'error' => $exception->getMessage(),
                    ]);
                }
            }
        }

        $booking->refresh();
        $booking->load(['user:id,name,email', 'tourPackage.destination', 'participants', 'payments', 'promo']);

        return view('User.bookings.show', compact('booking'));
    }

    public function invoice(Booking $booking)
    {
        $this->authorize('view', $booking);
        abort_unless(
            $booking->payments()->where('status', PaymentStatus::VERIFIED->value)->exists(),
            403
        );

        $booking->load(['user:id,name,email', 'tourPackage.destination', 'payments', 'promo']);

        $paidTotal = $booking->payments
            ->where('status', PaymentStatus::VERIFIED)
            ->sum(fn (Payment $payment) => (float) $payment->amount);
        $remainingTotal = max(0, (float) $booking->total_price - $paidTotal);

        return Pdf::loadView('User.bookings.invoice-pdf', compact('booking', 'paidTotal', 'remainingTotal'))
            ->setPaper('a4')
            ->download('invoice-' . $booking->code . '.pdf');
    }

    public function cancel(Request $request, Booking $booking, CancelBookingAction $action): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $requiresRefund = $booking->payments()
            ->where('status', PaymentStatus::VERIFIED->value)
            ->exists();

        $data = $request->validate([
            'reason' => [$requiresRefund ? 'required' : 'nullable', 'string', 'max:500'],
            'refund_proof' => [$requiresRefund ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $proofPath = null;
        if ($requiresRefund) {
            $proofFile = $request->file('refund_proof');
            $proofPath = $proofFile->storeAs(
                'refund-proofs',
                Str::uuid() . '.' . $proofFile->guessExtension(),
                'local'
            );
            if (! $proofPath) {
                return back()->withInput()->withErrors(['refund_proof' => 'Bukti transfer gagal disimpan. Silakan coba kembali.']);
            }
        }

        try {
            $action->execute($booking, $data['reason'] ?? 'Dibatalkan oleh customer', $proofPath);
        } catch (DomainException $e) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            return back()->with('error', $e->getMessage());
        } catch (Throwable $exception) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            throw $exception;
        }

        return redirect()->route('user.bookings.show', $booking->code)
            ->with('success', $requiresRefund
                ? 'Booking dibatalkan. Permintaan refund telah dikirim dan menunggu diproses admin.'
                : 'Booking berhasil dibatalkan.');
    }
}