<?php

use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;

it('lists the hotels with their lowest price', function () {
    $hotel = Hotel::factory()->create(['city' => 'Nice']);
    RoomType::factory()->for($hotel)->create(['base_price' => 9000]);
    RoomType::factory()->for($hotel)->create(['base_price' => 15000]);
    Hotel::factory()->create(['city' => 'Lyon']);

    $this->get(route('home', ['city' => 'Nice']))
        ->assertInertia(fn ($page) => $page
            ->component('home')
            ->has('hotels', 1)
            ->where('hotels.0.min_price', 9000)
            ->has('cities', 2));
});

it('shows the room offers of a hotel for the requested stay', function () {
    $this->travelTo('2027-03-01');
    $roomType = RoomType::factory()->create(['base_price' => 10000, 'capacity' => 2]);
    Room::factory()->for($roomType)->create(['hotel_id' => $roomType->hotel_id]);

    $this->get(route('hotels.show', [
        'hotel' => $roomType->hotel,
        'check_in' => '2027-03-10',
        'check_out' => '2027-03-13',
        'guests' => 2,
    ]))->assertInertia(fn ($page) => $page
        ->component('hotels/show')
        ->where('nights', 3)
        ->where('offers.0.total', 30000)
        ->where('offers.0.available_rooms', 1));
});

it('falls back to default dates when the query string is invalid', function () {
    $this->travelTo('2027-03-01');
    $hotel = Hotel::factory()->create();

    $this->get(route('hotels.show', ['hotel' => $hotel, 'check_in' => 'not-a-date', 'guests' => 99]))
        ->assertInertia(fn ($page) => $page
            ->where('search.check_in', '2027-03-02')
            ->where('search.check_out', '2027-03-04')
            ->where('search.guests', 8));
});
