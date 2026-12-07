<?php

use App\Models\RoomType;
use App\Support\Stay;

it('uses the base price for every night by default', function () {
    $roomType = RoomType::factory()->create(['base_price' => 10000]);

    $prices = $roomType->nightlyPrices(Stay::fromDates('2027-03-10', '2027-03-13'));

    expect($prices)->toBe([
        '2027-03-10' => 10000,
        '2027-03-11' => 10000,
        '2027-03-12' => 10000,
    ]);
});

it('applies the rate defined for a specific night', function () {
    $roomType = RoomType::factory()->create(['base_price' => 10000]);
    $roomType->rates()->create(['date' => '2027-03-12', 'price' => 15000]);
    $roomType->rates()->create(['date' => '2027-03-20', 'price' => 99900]);

    $prices = $roomType->nightlyPrices(Stay::fromDates('2027-03-11', '2027-03-13'));

    expect($prices)->toBe([
        '2027-03-11' => 10000,
        '2027-03-12' => 15000,
    ])->and(array_sum($prices))->toBe(25000);
});
