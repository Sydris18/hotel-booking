<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\BookingNight;
use App\Models\Room;
use App\Support\Stay;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response|RedirectResponse
    {
        if (! $request->user()?->is_admin) {
            return to_route('bookings.index');
        }

        $today = today();
        $tonight = new Stay($today, $today->addDay());
        $totalRooms = Room::count();
        $occupiedTonight = Booking::active()->overlapping($tonight)->count();

        return Inertia::render('dashboard', [
            'stats' => [
                'arrivals' => Booking::active()->where('check_in', $today->toDateString())->count(),
                'departures' => Booking::active()->where('check_out', $today->toDateString())->count(),
                'occupied' => $occupiedTonight,
                'rooms' => $totalRooms,
                'occupancy' => $totalRooms > 0 ? (int) round($occupiedTonight / $totalRooms * 100) : 0,
                'revenue_next_30_days' => (int) BookingNight::query()
                    ->whereBetween('date', [$today->toDateString(), $today->addDays(29)->toDateString()])
                    ->whereHas('booking', fn (Builder $booking) => $booking->where('status', 'confirmed'))
                    ->sum('price'),
            ],
            'upcomingArrivals' => BookingResource::collection(
                Booking::active()
                    ->with(['hotel', 'roomType', 'room'])
                    ->whereBetween('check_in', [$today->toDateString(), $today->addDays(6)->toDateString()])
                    ->orderBy('check_in')
                    ->limit(10)
                    ->get()
            ),
        ]);
    }
}
