<?php

namespace App\Support;

use App\Models\RoomType;

final readonly class RoomOffer
{
    /**
     * @param  array<string, int>  $nightlyPrices
     */
    public function __construct(
        public RoomType $roomType,
        public int $availableRooms,
        public array $nightlyPrices,
    ) {}

    public function total(): int
    {
        return array_sum($this->nightlyPrices);
    }

    public function isAvailable(): bool
    {
        return $this->availableRooms > 0;
    }
}
