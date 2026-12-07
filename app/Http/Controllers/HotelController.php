<?php

namespace App\Http\Controllers;

use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use App\Services\Availability;
use App\Support\RoomOffer;
use App\Support\SearchCriteria;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HotelController extends Controller
{
    public function show(Request $request, Hotel $hotel, Availability $availability): Response
    {
        $criteria = SearchCriteria::fromRequest($request);

        $offers = $availability->forHotel($hotel, $criteria->stay, $criteria->guests);

        return Inertia::render('hotels/show', [
            'hotel' => HotelResource::make($hotel),
            'search' => $criteria->toArray(),
            'nights' => $criteria->stay->nights(),
            'offers' => $offers->map(fn (RoomOffer $offer) => [
                'room_type_id' => $offer->roomType->id,
                'name' => $offer->roomType->name,
                'description' => $offer->roomType->description,
                'capacity' => $offer->roomType->capacity,
                'available_rooms' => $offer->availableRooms,
                'total' => $offer->total(),
            ])->values(),
        ]);
    }
}
