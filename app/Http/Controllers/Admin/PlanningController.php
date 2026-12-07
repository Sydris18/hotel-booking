<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use App\Support\Stay;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Throwable;

class PlanningController extends Controller
{
    private const int DAYS = 14;

    public function __invoke(Request $request): Response
    {
        $hotels = Hotel::query()->orderBy('name')->get(['id', 'name', 'slug']);
        $hotel = $hotels->firstWhere('id', $request->integer('hotel')) ?? $hotels->first();
        $start = $this->startDate($request->string('from')->value());
        $window = new Stay($start, $start->addDays(self::DAYS));

        $rooms = $hotel === null ? collect() : Room::query()
            ->whereBelongsTo($hotel)
            ->with('roomType:id,name')
            ->orderBy('number')
            ->get();

        $bookings = $hotel === null ? collect() : Booking::active()
            ->whereBelongsTo($hotel)
            ->overlapping($window)
            ->get(['reference', 'room_id', 'guest_name', 'check_in', 'check_out', 'guests']);

        return Inertia::render('admin/planning', [
            'hotels' => $hotels,
            'hotelId' => $hotel?->id,
            'from' => $start->toDateString(),
            'days' => $window->dates(),
            'rooms' => $rooms->map(fn (Room $room) => [
                'id' => $room->id,
                'number' => $room->number,
                'room_type' => $room->roomType->name,
            ]),
            'bookings' => $bookings->map(fn (Booking $booking) => [
                'reference' => $booking->reference,
                'room_id' => $booking->room_id,
                'guest_name' => $booking->guest_name,
                'guests' => $booking->guests,
                'check_in' => $booking->check_in->toDateString(),
                'check_out' => $booking->check_out->toDateString(),
            ]),
        ]);
    }

    private function startDate(string $value): CarbonImmutable
    {
        try {
            return $value === '' ? today() : CarbonImmutable::createFromFormat('Y-m-d', $value)?->startOfDay() ?? today();
        } catch (Throwable) {
            return today();
        }
    }
}
