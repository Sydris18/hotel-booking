<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'room_type_id' => RoomType::factory(),
            'hotel_id' => fn (array $attributes) => RoomType::query()->whereKey($attributes['room_type_id'])->sole()->hotel_id,
            'number' => (string) fake()->unique()->numberBetween(100, 999),
            'floor' => null,
        ];
    }
}
