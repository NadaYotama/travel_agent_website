<?php

namespace App\Notifications;

use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentVerified extends Notification
{
    use Queueable;

    public function __construct(
        private readonly Booking $booking,
        private readonly float $paidTotal,
        private readonly float $remainingTotal
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $invoice = Pdf::loadView('User.bookings.invoice-pdf', [
            'booking' => $this->booking,
            'paidTotal' => $this->paidTotal,
            'remainingTotal' => $this->remainingTotal,
        ])->output();

        return (new MailMessage)
            ->subject('Pembayaran terverifikasi - ' . $this->booking->code)
            ->greeting('Halo ' . $this->booking->user->name . '!')
            ->line('Pembayaran untuk pesanan ' . $this->booking->code . ' telah berhasil diverifikasi.')
            ->line('Invoice terbaru terlampir pada email ini.')
            ->action('Lihat detail pesanan', route('user.bookings.show', $this->booking->code))
            ->attachData($invoice, 'invoice-' . $this->booking->code . '.pdf', [
                'mime' => 'application/pdf',
            ])
            ->line('Terima kasih telah memesan perjalanan bersama kami.');
    }
}
