<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use InvalidArgumentException;

/**
 * A stay from check-in day to check-out day.
 *
 * A guest arriving on the 10th and leaving on the 12th sleeps two nights:
 * the 10th and the 11th. The room is free again on the 12th.
 */
final readonly class Stay
{
    public CarbonImmutable $checkIn;

    public CarbonImmutable $checkOut;

    public function __construct(CarbonImmutable $checkIn, CarbonImmutable $checkOut)
    {
        $this->checkIn = $checkIn->startOfDay();
        $this->checkOut = $checkOut->startOfDay();

        if ($this->checkOut->lte($this->checkIn)) {
            throw new InvalidArgumentException('Check-out must be after check-in.');
        }
    }

    public static function fromDates(string $checkIn, string $checkOut): self
    {
        return new self(CarbonImmutable::parse($checkIn), CarbonImmutable::parse($checkOut));
    }

    public function nights(): int
    {
        return (int) $this->checkIn->diffInDays($this->checkOut);
    }

    /**
     * The date of every night of the stay, formatted as Y-m-d.
     *
     * @return list<string>
     */
    public function dates(): array
    {
        $dates = [];

        foreach (CarbonPeriod::create($this->checkIn, $this->checkOut->subDay()) as $date) {
            $dates[] = $date->toDateString();
        }

        return $dates;
    }
}
