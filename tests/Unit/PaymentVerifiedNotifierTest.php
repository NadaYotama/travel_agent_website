<?php

namespace Tests\Unit;

use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Destination;
use App\Models\Payment;
use App\Models\TourPackage;
use App\Models\User;
use App\Notifications\PaymentVerified;
use App\Services\PaymentVerifiedNotifier;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PaymentVerifiedNotifierTest extends TestCase
{
    public function test_verified_invoice_notification_is_sent_to_the_customer_account_email(): void
    {
        Notification::fake();

        $customer = User::make(['name' => 'Customer', 'email' => 'customer@gmail.com']);
        $customer->setAttribute('id', 10);

        $destination = Destination::make(['name' => 'Bali']);
        $package = TourPackage::make(['title' => 'Paket Bali']);
        $package->setRelation('destination', $destination);

        $booking = Booking::make([
            'code' => 'BOOK-123',
            'user_id' => 10,
            'total_price' => 100000,
            'subtotal_price' => 100000,
            'discount_amount' => 0,
            'tax_amount' => 0,
            'tax_rate' => 0,
            'total_participants' => 1,
        ]);
        $booking->setAttribute('id', 20);
        $booking->setAttribute('created_at', now());
        $booking->setRelation('user', $customer);
        $booking->setRelation('tourPackage', $package);
        $booking->setRelation('promo', null);

        $payment = Payment::make([
            'booking_id' => 20,
            'amount' => 100000,
            'status' => PaymentStatus::VERIFIED,
        ]);
        $payment->setAttribute('id', 30);
        $payment->setRelation('booking', $booking);
        $booking->setRelation('payments', new Collection([$payment]));

        $this->assertTrue(app(PaymentVerifiedNotifier::class)->send($payment));

        Notification::assertSentTo($customer, PaymentVerified::class);

        $mail = (new PaymentVerified($booking, 100000, 0))->toMail($customer);
        $this->assertCount(1, $mail->rawAttachments);
        $this->assertSame('invoice-BOOK-123.pdf', $mail->rawAttachments[0]['name']);
        $this->assertStringStartsWith('%PDF', $mail->rawAttachments[0]['data']);
    }
}
