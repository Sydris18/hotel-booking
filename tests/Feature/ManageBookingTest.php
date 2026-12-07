<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;

beforeEach(function () {
    $this->travelTo('2027-03-01');
});

it('lists only my bookings', function () {
    $user = User::factory()->create();
    Booking::factory()->for($user)->create();
    Booking::factory()->create();

    $this->actingAs($user)
        ->get(route('bookings.index'))
        ->assertInertia(fn ($page) => $page->component('bookings/index')->has('bookings', 1));
});

it('forbids looking at someone else\'s booking', function () {
    $booking = Booking::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('bookings.show', $booking))
        ->assertForbidden();
});

it('lets the front desk look at any booking', function () {
    $booking = Booking::factory()->create();

    $this->actingAs(User::factory()->admin()->create())
        ->get(route('bookings.show', $booking))
        ->assertOk();
});

it('cancels my upcoming booking and frees the room', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->for($user)->between('2027-03-10', '2027-03-12')->create();

    $this->actingAs($user)
        ->post(route('bookings.cancel', $booking))
        ->assertRedirect();

    expect($booking->fresh())
        ->status->toBe(BookingStatus::Cancelled)
        ->cancelled_at->not->toBeNull()
        ->and(Booking::active()->count())->toBe(0);
});

it('cannot cancel a stay that has already started', function () {
    $user = User::factory()->create();
    $booking = Booking::factory()->for($user)->between('2027-03-01', '2027-03-03')->create();

    $this->actingAs($user)
        ->post(route('bookings.cancel', $booking))
        ->assertForbidden();
});

it('cannot cancel someone else\'s booking', function () {
    $booking = Booking::factory()->between('2027-03-10', '2027-03-12')->create();

    $this->actingAs(User::factory()->create())
        ->post(route('bookings.cancel', $booking))
        ->assertForbidden();

    expect($booking->fresh()->status)->toBe(BookingStatus::Confirmed);
});
