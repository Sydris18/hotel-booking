<?php

namespace App\Http\Controllers;

use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use App\Support\SearchCriteria;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $criteria = SearchCriteria::fromRequest($request);

        $hotels = Hotel::query()
            ->when($criteria->city, fn ($query, string $city) => $query->where('city', $city))
            ->withMin('roomTypes as min_price', 'base_price')
            ->withCount('rooms')
            ->orderBy('name')
            ->get();

        return Inertia::render('home', [
            'hotels' => HotelResource::collection($hotels),
            'cities' => Hotel::query()->distinct()->orderBy('city')->pluck('city'),
            'search' => $criteria->toArray(),
        ]);
    }
}
