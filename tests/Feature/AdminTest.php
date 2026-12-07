<?php

use App\Models\Booking;
use App\Models\User;

it('keeps the back office for the front desk', function (string $route) {
    $this->actingAs(User::factory()->create())
        ->get(route($route))
        ->assertForbidden();
})->with(['admin.bookings.index', 'admin.planning']);

it('lists and filters bookings', function () {
    $booking = Booking::factory()->create(['guest_name' => 'Marie Curie']);
    Booking::factory()->count(2)->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.bookings.index', ['search' => 'Curie']))
        ->assertInertia(fn ($page) => $page
            ->component('admin/bookings/index')
            ->has('bookings.data', 1)
            ->where('bookings.data.0.reference', $booking->reference));
});

it('shows the room planning of a hotel', function () {
    $this->travelTo('2027-03-01');
    $booking = Booking::factory()->between('2027-03-02', '2027-03-04')->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('admin.planning', ['hotel' => $booking->hotel_id]))
        ->assertInertia(fn ($page) => $page
            ->component('admin/planning')
            ->has('days', 14)
            ->has('rooms', 1)
            ->where('bookings.0.reference', $booking->reference));
});

it('sends guests to their bookings instead of the dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertRedirect(route('bookings.index'));
});

it('shows the dashboard to the front desk', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('dashboard'))
        ->assertInertia(fn ($page) => $page->component('dashboard')->has('stats'));
});
