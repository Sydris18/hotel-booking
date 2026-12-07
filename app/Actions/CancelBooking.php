<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Models\Booking;

class CancelBooking
{
    public function handle(Booking $booking): void
    {
        $booking->update([
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
