<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Notifications\PaymentVerified;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PaymentVerifiedNotifier
{
    public function send(Payment $payment): bool
    {
        $payment->loadMissing([
            'booking.user',
            'booking.tourPackage.destination',
            'booking.promo',
            'booking.payments',
        ]);

        $booking = $payment->booking;
        $paidTotal = $booking->payments
            ->filter(fn (Payment $bookingPayment) => $bookingPayment->status === PaymentStatus::VERIFIED)
            ->sum(fn (Payment $bookingPayment) => (float) $bookingPayment->amount);
        $remainingTotal = max(0, (float) $booking->total_price - $paidTotal);

        try {
            $booking->user->notify(new PaymentVerified($booking, $paidTotal, $remainingTotal));
        } catch (TransportExceptionInterface $exception) {
            Log::error('Verified payment invoice email could not be sent.', [
                'payment_id' => $payment->id,
                'booking_id' => $booking->id,
                'customer_id' => $booking->user_id,
                'exception' => $exception,
            ]);

            return false;
        }

        return true;
    }
}
