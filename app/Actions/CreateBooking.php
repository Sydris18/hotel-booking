<?php

namespace App\Actions;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\RoomType;
use App\Models\User;
use App\Notifications\BookingConfirmed;
use App\Services\Availability;
use App\Support\Stay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class CreateBooking
{
    public function __construct(private Availability $availability) {}

    /**
     * @param  array{guest_name: string, guest_email: string, guests: int}  $details
     */
    public function handle(User $user, RoomType $roomType, Stay $stay, array $details): Booking
    {
        if ($details['guests'] > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests' => __('This room sleeps :count guests at most.', ['count' => $roomType->capacity]),
            ]);
        }

        $booking = DB::transaction(function () use ($user, $roomType, $stay, $details) {
            // Two people booking the last room at the same time: the second
            // request waits here until the first transaction commits.
            RoomType::query()->whereKey($roomType->id)->lockForUpdate()->first();

            $room = $this->availability->findFreeRoom($roomType, $stay);

            if ($room === null) {
                throw ValidationException::withMessages([
                    'room_type_id' => __('Sorry, this room is no longer available for these dates.'),
                ]);
            }

            $prices = $roomType->nightlyPrices($stay);

            $booking = Booking::create([
                'reference' => Booking::generateReference(),
                'user_id' => $user->id,
                'hotel_id' => $roomType->hotel_id,
                'room_type_id' => $roomType->id,
                'room_id' => $room->id,
                'guest_name' => $details['guest_name'],
                'guest_email' => $details['guest_email'],
                'check_in' => $stay->checkIn,
                'check_out' => $stay->checkOut,
                'guests' => $details['guests'],
                'total_price' => array_sum($prices),
                'status' => BookingStatus::Confirmed,
            ]);

            $booking->nights()->createMany(
                collect($prices)->map(fn (int $price, string $date) => ['date' => $date, 'price' => $price])->values()->all()
            );

            return $booking;
        });

        Notification::route('mail', [$booking->guest_email => $booking->guest_name])
            ->notify((new BookingConfirmed($booking))->locale(app()->getLocale()));

        return $booking;
    }
}
