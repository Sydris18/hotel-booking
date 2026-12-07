<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Front Desk',
            'email' => 'admin@example.com',
        ]);

        User::factory()->create([
            'name' => 'Alice Martin',
            'email' => 'guest@example.com',
        ]);

        User::factory(8)->create();

        $this->call([
            HotelSeeder::class,
            BookingSeeder::class,
        ]);
    }
}
