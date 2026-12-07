<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Number;

class BookingConfirmed extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Booking $booking) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking->loadMissing('hotel', 'roomType');

        return (new MailMessage)
            ->subject("Booking {$booking->reference} confirmed")
            ->greeting("Hello {$booking->guest_name},")
            ->line("Your stay at {$booking->hotel->name} is confirmed.")
            ->line("Room: {$booking->roomType->name}")
            ->line('Dates: '.$booking->check_in->format('D j M Y').' to '.$booking->check_out->format('D j M Y'))
            ->line('Total: '.Number::currency($booking->total_price / 100, 'EUR', 'en'))
            ->action('View my booking', route('bookings.show', $booking))
            ->line('We look forward to welcoming you.');
    }
}
