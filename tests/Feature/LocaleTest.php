<?php

use App\Enums\BookingStatus;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the site is in french by default', function () {
    $this->get(route('home'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('locale', 'fr')
            ->where('translations.Find your next stay', 'Trouvez votre prochain séjour')
        );
});

test('a visitor can switch to english', function () {
    $this->from(route('home'))
        ->get(route('locale', 'en'))
        ->assertRedirect(route('home'))
        ->assertSessionHas('locale', 'en');

    $this->get(route('home'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('locale', 'en')
            ->where('translations', [])
        );
});

test('an unknown locale is rejected', function () {
    $this->get('/locale/de')->assertNotFound();
});

test('validation messages follow the locale', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('bookings.store'), [])
        ->assertSessionHasErrors(['guest_name' => 'Le champ nom complet est obligatoire.']);
});

test('booking statuses are translated', function () {
    expect(BookingStatus::Confirmed->label())->toBe('Confirmée');

    app()->setLocale('en');

    expect(BookingStatus::Confirmed->label())->toBe('Confirmed');
});
