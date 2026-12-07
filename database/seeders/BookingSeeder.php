<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Support\Stay;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Fill the next weeks with realistic, non-overlapping bookings.
     */
    public function run(): void
    {
        $guests = User::where('is_admin', false)->get();

        Room::with('roomType')->each(function (Room $room) use ($guests) {
            $date = today()->subDays(fake()->numberBetween(0, 6));
            $end = today()->addDays(45);

            while ($date->lt($end)) {
                $date = $date->addDays(fake()->numberBetween(0, 4));
                $stay = new Stay($date, $date->addDays(fake()->numberBetween(1, 5)));
                $guest = $guests->random();
                $prices = $room->roomType->nightlyPrices($stay);

                $booking = Booking::create([
                    'reference' => Booking::generateReference(),
                    'user_id' => $guest->id,
                    'hotel_id' => $room->hotel_id,
                    'room_type_id' => $room->room_type_id,
                    'room_id' => $room->id,
                    'guest_name' => $guest->name,
                    'guest_email' => $guest->email,
                    'check_in' => $stay->checkIn,
                    'check_out' => $stay->checkOut,
                    'guests' => fake()->numberBetween(1, $room->roomType->capacity),
                    'total_price' => array_sum($prices),
                    'status' => BookingStatus::Confirmed,
                ]);

                $booking->nights()->createMany(
                    collect($prices)->map(fn (int $price, string $night) => ['date' => $night, 'price' => $price])->values()->all()
                );

                $date = $stay->checkOut;
            }
        });
    }
}
