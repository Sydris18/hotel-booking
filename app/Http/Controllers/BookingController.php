<?php

namespace App\Http\Controllers;

use App\Actions\CancelBooking;
use App\Actions\CreateBooking;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Resources\BookingResource;
use App\Http\Resources\HotelResource;
use App\Models\Booking;
use App\Models\RoomType;
use App\Services\Availability;
use App\Support\SearchCriteria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BookingController extends Controller
{
    public function index(Request $request): Response
    {
        $bookings = $request->user()?->bookings()
            ->with(['hotel', 'roomType'])
            ->orderByDesc('check_in')
            ->get();

        return Inertia::render('bookings/index', [
            'bookings' => BookingResource::collection($bookings ?? []),
        ]);
    }

    public function create(Request $request, Availability $availability): Response
    {
        $roomType = RoomType::with('hotel')->findOrFail($request->integer('room_type'));
        $criteria = SearchCriteria::fromRequest($request);
        $prices = $roomType->nightlyPrices($criteria->stay);

        return Inertia::render('bookings/create', [
            'hotel' => HotelResource::make($roomType->hotel),
            'roomType' => [
                'id' => $roomType->id,
                'name' => $roomType->name,
                'capacity' => $roomType->capacity,
                'description' => $roomType->description,
            ],
            'search' => $criteria->toArray(),
            'available' => $availability->findFreeRoom($roomType, $criteria->stay) !== null,
            'prices' => collect($prices)->map(fn (int $price, string $date) => ['date' => $date, 'price' => $price])->values(),
            'total' => array_sum($prices),
        ]);
    }

    public function store(StoreBookingRequest $request, CreateBooking $createBooking): RedirectResponse
    {
        $booking = $createBooking->handle(
            $request->user(),
            $request->roomType(),
            $request->stay(),
            [
                'guest_name' => $request->string('guest_name')->value(),
                'guest_email' => $request->string('guest_email')->value(),
                'guests' => $request->integer('guests'),
            ],
        );

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Your booking is confirmed.')]);

        return to_route('bookings.show', $booking);
    }

    public function show(Booking $booking): Response
    {
        $this->authorize('view', $booking);

        $booking->load(['hotel', 'roomType', 'room', 'nights']);

        return Inertia::render('bookings/show', [
            'booking' => BookingResource::make($booking),
        ]);
    }

    public function cancel(Booking $booking, CancelBooking $cancelBooking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $cancelBooking->handle($booking);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Booking :reference has been cancelled.', ['reference' => $booking->reference])]);

        return back();
    }
}
