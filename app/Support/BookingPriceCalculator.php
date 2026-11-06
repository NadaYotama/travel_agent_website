<?php

namespace App\Support;

use App\Models\Promo;

class BookingPriceCalculator
{
    public const TAX_RATE = 11.00;

    /**
     * @return array{subtotal_price: int, discount_amount: int, tax_amount: int, tax_rate: float, total_price: int}
     */
    public function calculate(float $unitPrice, int $participants, ?Promo $promo = null): array
    {
        $subtotal = (int) round($unitPrice * $participants);
        $discount = $promo
            ? min($subtotal, (int) round($promo->discount_type === Promo::TYPE_PERCENT
                ? $subtotal * (float) $promo->discount_value / 100
                : (float) $promo->discount_value))
            : 0;
        $taxableAmount = $subtotal - $discount;
        $tax = (int) round($taxableAmount * self::TAX_RATE / 100);

        return [
            'subtotal_price' => $subtotal,
            'discount_amount' => $discount,
            'tax_amount' => $tax,
            'tax_rate' => self::TAX_RATE,
            'total_price' => $taxableAmount + $tax,
        ];
    }
}
