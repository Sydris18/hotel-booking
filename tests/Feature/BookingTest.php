<?php

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Notifications\BookingConfirmed;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    $this->travelTo('2027-03-01');
    Notification::fake();

    $this->user = User::factory()->create();
    $this->roomType = RoomType::factory()->create(['capacity' => 2, 'base_price' => 10000]);
    $this->room = Room::factory()->for($this->roomType)->create(['hotel_id' => $this->roomType->hotel_id]);
});

function bookingPayload(array $overrides = []): array
{
    return array_merge([
        'room_type_id' => test()->roomType->id,
        'check_in' => '2027-03-10',
        'check_out' => '2027-03-12',
        'guests' => 2,
        'guest_name' => 'Jane Doe',
        'guest_email' => 'jane@example.com',
    ], $overrides);
}

it('asks guests to log in before booking', function () {
    $this->post(route('bookings.store'), bookingPayload())
        ->assertRedirect(route('login'));

    expect(Booking::count())->toBe(0);
});

it('books a room and stores the price of each night', function () {
    $this->roomType->rates()->create(['date' => '2027-03-11', 'price' => 13000]);

    $response = $this->actingAs($this->user)->post(route('bookings.store'), bookingPayload());

    $booking = Booking::sole();
    $response->assertRedirect(route('bookings.show', $booking));

    expect($booking)
        ->user_id->toBe($this->user->id)
        ->room_id->toBe($this->room->id)
        ->status->toBe(BookingStatus::Confirmed)
        ->total_price->toBe(23000)
        ->and($booking->nights()->pluck('price')->all())->toBe([10000, 13000]);

    Notification::assertSentOnDemand(
        BookingConfirmed::class,
        fn (BookingConfirmed $notification, array $channels, object $notifiable) => $notifiable->routes['mail'] === ['jane@example.com' => 'Jane Doe'],
    );
});

it('refuses a booking when every room is taken', function () {
    Booking::factory()->for($this->room)->between('2027-03-11', '2027-03-13')->create();

    $this->actingAs($this->user)
        ->post(route('bookings.store'), bookingPayload())
        ->assertSessionHasErrors('room_type_id');

    expect(Booking::count())->toBe(1);
    Notification::assertNothingSent();
});

it('never books the same room twice for the same night', function () {
    $this->actingAs($this->user)->post(route('bookings.store'), bookingPayload());
    $this->actingAs($this->user)->post(route('bookings.store'), bookingPayload());

    expect(Booking::count())->toBe(1);
});

it('validates the stay', function (array $overrides, string $field) {
    $this->actingAs($this->user)
        ->post(route('bookings.store'), bookingPayload($overrides))
        ->assertSessionHasErrors($field);
})->with([
    'arrival in the past' => [['check_in' => '2027-02-20'], 'check_in'],
    'departure before arrival' => [['check_out' => '2027-03-09'], 'check_out'],
    'stay too long' => [['check_out' => '2027-04-30'], 'check_out'],
    'too many guests' => [['guests' => 3], 'guests'],
    'missing email' => [['guest_email' => ''], 'guest_email'],
]);

it('shows the booking form with the price of the stay', function () {
    $this->actingAs($this->user)
        ->get(route('bookings.create', [
            'room_type' => $this->roomType->id,
            'check_in' => '2027-03-10',
            'check_out' => '2027-03-13',
            'guests' => 2,
        ]))
        ->assertInertia(fn ($page) => $page
            ->component('bookings/create')
            ->where('available', true)
            ->where('total', 30000)
            ->has('prices', 3));
});
