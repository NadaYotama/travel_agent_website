<?php

namespace App\Actions\Booking;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Promo;
use App\Models\TourPackage;
use App\Models\User;
use App\Support\BookingPriceCalculator;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateBookingAction
{
    public function execute(User $user, TourPackage $package, array $data, BookingPriceCalculator $priceCalculator): Booking
    {
        return DB::transaction(function () use ($user, $package, $data, $priceCalculator) {
            $package = TourPackage::lockForUpdate()->findOrFail($package->id);

            if (! $package->is_bookable) {
                throw new \DomainException('Paket ini sudah tidak dapat dipesan.');
            }

            if ($package->quota < $data['total_participants']) {
                throw new \DomainException('Kuota paket tidak mencukupi.');
            }

            $promo = null;
            if (filled($data['promo_code'] ?? null)) {
                $promo = Promo::query()
                    ->where('code', strtoupper($data['promo_code']))
                    ->lockForUpdate()
                    ->first();

                if (! $promo) {
                    throw new DomainException('Kode promo tidak ditemukan.');
                }

                if ($promo->valid_until->endOfDay()->isPast()) {
                    throw new DomainException('Masa berlaku kode promo telah berakhir.');
                }

                $usedCount = $promo->bookings()
                    ->where('status', '!=', BookingStatus::CANCELLED->value)
                    ->count();

                if ($usedCount >= $promo->quota) {
                    throw new DomainException('Kuota penggunaan kode promo telah habis.');
                }
            }

            $pricing = $priceCalculator->calculate(
                (float) $package->price,
                $data['total_participants'],
                $promo
            );

            $package->decrement('quota', $data['total_participants']);

            $booking = Booking::create([
                'code'               => 'BKG-' . strtoupper(Str::random(8)),
                'user_id'            => $user->id,
                'tour_package_id'    => $package->id,
                'promo_id'           => $promo?->id,
                'total_participants' => $data['total_participants'],
                ...$pricing,
                'status'             => BookingStatus::PENDING,
                'pickup_address'     => $data['pickup_address'],
            ]);

            $booking->participants()->createMany($data['participants']);

            return $booking;
        });
    }
}