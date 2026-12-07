<?php

namespace App\Services;

use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use App\Support\RoomOffer;
use App\Support\Stay;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Availability
{
    /**
     * Room types of the hotel that fit the party, with free rooms and prices for the stay.
     *
     * Runs a fixed number of queries whatever the number of room types.
     *
     * @return Collection<int, RoomOffer>
     */
    public function forHotel(Hotel $hotel, Stay $stay, int $guests): Collection
    {
        return $hotel->roomTypes()
            ->where('capacity', '>=', $guests)
            ->withCount(['rooms as free_rooms_count' => function (Builder $rooms) use ($stay) {
                /** @var Builder<Room> $rooms */
                $rooms->freeDuring($stay);
            }])
            ->with(['rates' => fn (HasMany $rates) => $rates->whereIn('date', $stay->dates())])
            ->orderBy('base_price')
            ->get()
            ->map(fn (RoomType $roomType) => new RoomOffer(
                roomType: $roomType,
                availableRooms: (int) $roomType->getAttribute('free_rooms_count'),
                nightlyPrices: $roomType->nightlyPrices($stay),
            ));
    }

    public function findFreeRoom(RoomType $roomType, Stay $stay): ?Room
    {
        return $roomType->rooms()->freeDuring($stay)->orderBy('number')->first();
    }
}
