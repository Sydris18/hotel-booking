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
            ->subject(__('Booking :reference confirmed', ['reference' => $booking->reference]))
            ->greeting(__('Hello :name,', ['name' => $booking->guest_name]))
            ->line(__('Your stay at :hotel is confirmed.', ['hotel' => $booking->hotel->name]))
            ->line(__('Room: :room', ['room' => $booking->roomType->name]))
            ->line(__('Dates: :from to :to', [
                'from' => $booking->check_in->translatedFormat('D j M Y'),
                'to' => $booking->check_out->translatedFormat('D j M Y'),
            ]))
            ->line(__('Total: :amount', [
                'amount' => Number::currency($booking->total_price / 100, 'EUR', app()->getLocale()),
            ]))
            ->action(__('View my booking'), route('bookings.show', $booking))
            ->line(__('We look forward to welcoming you.'));
    }
}
