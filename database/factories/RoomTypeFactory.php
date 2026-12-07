<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hotel_id' => Hotel::factory(),
            'name' => fake()->randomElement(['Double Standard', 'Double Supérieure', 'Chambre Twin', 'Suite Junior']),
            'capacity' => 2,
            'base_price' => 12000,
            'description' => fake()->sentence(),
        ];
    }
}
