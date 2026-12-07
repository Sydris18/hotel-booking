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
                'description' => 'Petit hôtel de charme près des Grands Boulevards, à cinq minutes de l’Opéra.',
                'room_types' => [
                    ['Double Standard', 2, 13500, 6, 'Lit queen size, douche à l’italienne, vue sur cour.'],
                    ['Double Supérieure', 2, 17500, 4, 'Lit king size et petit balcon sur rue.'],
                    ['Chambre Familiale', 4, 24000, 2, 'Un lit double et deux lits simples, idéale pour les familles.'],
                ],
            ],
            [
                'name' => 'Villa Belle Rive',
                'city' => 'Nice',
                'address' => '48 promenade des Anglais',
                'description' => 'Villa en bord de mer avec jardin, à cinq minutes à pied de la vieille ville.',
                'room_types' => [
                    ['Chambre Jardin', 2, 11000, 5, 'Chambre en rez-de-jardin, ouverte sur le jardin.'],
                    ['Double Vue Mer', 2, 16000, 5, 'Chambre double avec vue dégagée sur la baie des Anges.'],
                    ['Suite Junior', 3, 22000, 2, 'Coin salon séparé et canapé-lit.'],
                ],
            ],
            [
                'name' => 'Le Relais Saint-Jean',
                'city' => 'Lyon',
                'address' => '3 place du Change',
                'description' => 'Bâtiment Renaissance rénové dans le Vieux Lyon, près de la Saône.',
                'room_types' => [
                    ['Chambre Simple', 1, 8500, 4, 'Chambre compacte avec un lit simple, parfaite pour les déplacements professionnels.'],
                    ['Double Standard', 2, 11500, 6, 'Lit double et murs en pierres apparentes.'],
                    ['Chambre Twin', 2, 12000, 3, 'Deux lits simples.'],
                ],
            ],
        ];
    }
}
