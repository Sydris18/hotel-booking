<?php

namespace Database\Seeders;

use App\Models\Hotel;
use App\Models\RoomType;
use Carbon\CarbonPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HotelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->hotels() as $data) {
            $hotel = Hotel::create([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'city' => $data['city'],
                'address' => $data['address'],
                'description' => $data['description'],
            ]);

            $floor = 1;

            foreach ($data['room_types'] as [$name, $capacity, $price, $count, $description]) {
                $roomType = $hotel->roomTypes()->create([
                    'name' => $name,
                    'capacity' => $capacity,
                    'base_price' => $price,
                    'description' => $description,
                ]);

                for ($i = 1; $i <= $count; $i++) {
                    $roomType->rooms()->create([
                        'hotel_id' => $hotel->id,
                        'number' => sprintf('%d%02d', $floor, $i),
                        'floor' => $floor,
                    ]);
                }

                $this->seedWeekendRates($roomType);
                $floor++;
            }
        }
    }

    /**
     * Friday and Saturday nights cost 25% more over the next three months.
     */
    private function seedWeekendRates(RoomType $roomType): void
    {
        $rates = [];

        foreach (CarbonPeriod::create(today(), today()->addMonths(3)) as $date) {
            if ($date->isFriday() || $date->isSaturday()) {
                $rates[] = [
                    'date' => $date->toDateString(),
                    'price' => (int) round($roomType->base_price * 1.25, -2),
                ];
            }
        }

        $roomType->rates()->createMany($rates);
    }

    /**
     * @return list<array{name: string, city: string, address: string, description: string, room_types: list<array{string, int, int, int, string}>}>
     */
    private function hotels(): array
    {
        return [
            [
                'name' => 'Hôtel des Arts',
                'city' => 'Paris',
                'address' => '12 rue de la Grange-Batelière',
                'description' => 'A small boutique hotel near the Grands Boulevards, five minutes from the Opéra.',
                'room_types' => [
                    ['Standard Double', 2, 13500, 6, 'Queen-size bed, rain shower, courtyard view.'],
                    ['Superior Double', 2, 17500, 4, 'King-size bed and a small balcony over the street.'],
                    ['Family Room', 4, 24000, 2, 'One double bed and two singles, ideal for families.'],
                ],
            ],
            [
                'name' => 'Villa Belle Rive',
                'city' => 'Nice',
                'address' => '48 promenade des Anglais',
                'description' => 'A seafront villa with a garden, five minutes on foot from the old town.',
                'room_types' => [
                    ['Garden Room', 2, 11000, 5, 'Ground floor room opening onto the garden.'],
                    ['Sea View Double', 2, 16000, 5, 'Double room with a full view of the Baie des Anges.'],
                    ['Junior Suite', 3, 22000, 2, 'Separate living area and a sofa bed.'],
                ],
            ],
            [
                'name' => 'Le Relais Saint-Jean',
                'city' => 'Lyon',
                'address' => '3 place du Change',
                'description' => 'Renovated Renaissance building in Vieux Lyon, close to the Saône.',
                'room_types' => [
                    ['Single Room', 1, 8500, 4, 'Compact room with a single bed, perfect for business trips.'],
                    ['Standard Double', 2, 11500, 6, 'Double bed and exposed stone walls.'],
                    ['Twin Room', 2, 12000, 3, 'Two single beds.'],
                ],
            ],
        ];
    }
}
