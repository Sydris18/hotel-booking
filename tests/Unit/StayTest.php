<?php

use App\Support\Stay;

it('counts nights, not days', function () {
    $stay = Stay::fromDates('2027-03-10', '2027-03-12');

    expect($stay->nights())->toBe(2)
        ->and($stay->dates())->toBe(['2027-03-10', '2027-03-11']);
});

it('handles a stay across the end of the month', function () {
    $stay = Stay::fromDates('2027-02-27', '2027-03-02');

    expect($stay->dates())->toBe(['2027-02-27', '2027-02-28', '2027-03-01']);
});

it('rejects a check-out on or before check-in', function (string $checkOut) {
    Stay::fromDates('2027-03-10', $checkOut);
})->with(['2027-03-10', '2027-03-09'])->throws(InvalidArgumentException::class);
