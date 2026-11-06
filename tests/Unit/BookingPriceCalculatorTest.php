<?php

namespace Tests\Unit;

use App\Models\Promo;
use App\Support\BookingPriceCalculator;
use PHPUnit\Framework\TestCase;

class BookingPriceCalculatorTest extends TestCase
{
    public function test_it_adds_tax_when_no_promo_is_applied(): void
    {
        $pricing = (new BookingPriceCalculator)->calculate(1000, 1);

        $this->assertSame([
            'subtotal_price' => 1000,
            'discount_amount' => 0,
            'tax_amount' => 110,
            'tax_rate' => 11.0,
            'total_price' => 1110,
        ], $pricing);
    }

    public function test_it_applies_percentage_promo_before_tax(): void
    {
        $promo = new Promo([
            'discount_type' => Promo::TYPE_PERCENT,
            'discount_value' => 10,
        ]);

        $pricing = (new BookingPriceCalculator)->calculate(1000, 2, $promo);

        $this->assertSame([
            'subtotal_price' => 2000,
            'discount_amount' => 200,
            'tax_amount' => 198,
            'tax_rate' => 11.0,
            'total_price' => 1998,
        ], $pricing);
    }

    public function test_it_caps_fixed_promo_at_subtotal(): void
    {
        $promo = new Promo([
            'discount_type' => Promo::TYPE_FIXED,
            'discount_value' => 1500,
        ]);

        $pricing = (new BookingPriceCalculator)->calculate(1000, 1, $promo);

        $this->assertSame([
            'subtotal_price' => 1000,
            'discount_amount' => 1000,
            'tax_amount' => 0,
            'tax_rate' => 11.0,
            'total_price' => 0,
        ], $pricing);
    }
}
