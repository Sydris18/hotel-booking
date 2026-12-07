<?php

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\Availability;
use App\Support\Stay;

beforeEach(function () {
    $this->travelTo('2027-03-01');

    $this->roomType = RoomType::factory()->create(['capacity' => 2]);
    $this->room = Room::factory()->for($this->roomType)->create(['hotel_id' => $this->roomType->hotel_id]);
});

function freeRoomFor(RoomType $roomType, string $checkIn, string $checkOut): ?Room
{
    return app(Availability::class)->findFreeRoom($roomType, Stay::fromDates($checkIn, $checkOut));
}

it('finds a room when nothing is booked', function () {
    expect(freeRoomFor($this->roomType, '2027-03-10', '2027-03-12')?->id)->toBe($this->room->id);
});

it('does not return a room booked on overlapping dates', function (string $checkIn, string $checkOut) {
    Booking::factory()->for($this->room)->between('2027-03-10', '2027-03-14')->create();

    expect(freeRoomFor($this->roomType, $checkIn, $checkOut))->toBeNull();
})->with([
    'same dates' => ['2027-03-10', '2027-03-14'],
    'inside' => ['2027-03-11', '2027-03-12'],
    'around' => ['2027-03-08', '2027-03-16'],
    'starts before' => ['2027-03-08', '2027-03-11'],
    'ends after' => ['2027-03-13', '2027-03-15'],
]);

it('allows back-to-back stays on the same room', function (string $checkIn, string $checkOut) {
    Booking::factory()->for($this->room)->between('2027-03-10', '2027-03-14')->create();

    expect(freeRoomFor($this->roomType, $checkIn, $checkOut))->not->toBeNull();
})->with([
    'arrives on departure day' => ['2027-03-14', '2027-03-16'],
    'leaves on arrival day' => ['2027-03-08', '2027-03-10'],
]);

it('ignores cancelled bookings', function () {
    Booking::factory()->for($this->room)->between('2027-03-10', '2027-03-14')->cancelled()->create();

    expect(freeRoomFor($this->roomType, '2027-03-10', '2027-03-14'))->not->toBeNull();
});

it('lists room types with the number of free rooms', function () {
    Room::factory()->for($this->roomType)->create(['hotel_id' => $this->roomType->hotel_id]);
    Booking::factory()->for($this->room)->between('2027-03-10', '2027-03-12')->create();

    $offers = app(Availability::class)->forHotel(
        $this->roomType->hotel,
        Stay::fromDates('2027-03-10', '2027-03-12'),
        guests: 2,
    );

    expect($offers)->toHaveCount(1)
        ->and($offers->first()->availableRooms)->toBe(1);
});

it('hides room types that are too small for the party', function () {
    $offers = app(Availability::class)->forHotel(
        $this->roomType->hotel,
        Stay::fromDates('2027-03-10', '2027-03-12'),
        guests: 3,
    );

    expect($offers)->toBeEmpty();
});
