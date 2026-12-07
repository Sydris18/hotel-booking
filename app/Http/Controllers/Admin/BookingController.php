<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->string('search')->trim()->value(),
            'hotel' => $request->integer('hotel') ?: null,
            'status' => BookingStatus::tryFrom($request->string('status')->value())?->value,
        ];

        $bookings = Booking::query()
            ->with(['hotel', 'roomType', 'room'])
            ->when($filters['search'], function (Builder $query, string $search) {
                $query->where(fn (Builder $query) => $query
                    ->where('reference', 'like', "%{$search}%")
                    ->orWhere('guest_name', 'like', "%{$search}%")
                    ->orWhere('guest_email', 'like', "%{$search}%"));
            })
            ->when($filters['hotel'], fn (Builder $query, int $hotel) => $query->where('hotel_id', $hotel))
            ->when($filters['status'], fn (Builder $query, string $status) => $query->where('status', $status))
            ->orderByDesc('check_in')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('admin/bookings/index', [
            'bookings' => BookingResource::collection($bookings),
            'hotels' => Hotel::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }
}
