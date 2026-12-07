<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $checkIn = today()->addDays(fake()->numberBetween(5, 30));

        return [
            'reference' => fn () => Booking::generateReference(),
            'user_id' => User::factory(),
            'room_id' => Room::factory(),
            'room_type_id' => fn (array $attributes) => Room::query()->whereKey($attributes['room_id'])->sole()->room_type_id,
            'hotel_id' => fn (array $attributes) => Room::query()->whereKey($attributes['room_id'])->sole()->hotel_id,
            'guest_name' => fake()->name(),
            'guest_email' => fake()->safeEmail(),
            'check_in' => $checkIn,
            'check_out' => $checkIn->addDays(2),
            'guests' => 2,
            'total_price' => 24000,
            'status' => BookingStatus::Confirmed,
        ];
    }

    public function between(string $checkIn, string $checkOut): static
    {
        return $this->state(fn () => [
            'check_in' => $checkIn,
            'check_out' => $checkOut,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
