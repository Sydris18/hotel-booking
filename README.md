# Hotel Booking

A small hotel booking engine built with Laravel, Inertia and React.

Guests search for a room by dates and number of guests, see the price of each night and book online. The front desk gets a back office with the list of bookings and a room planning.

## Features

- Search by city, dates and party size, with live availability per room type
- Nightly pricing: a base price per room type, overridden by date-specific rates (weekends, events)
- Booking with automatic room assignment and an email confirmation sent through the queue
- Guest area to view and cancel upcoming bookings
- Back office for the front desk: dashboard (arrivals, departures, occupancy, revenue), searchable booking list and a 14-day room planning
- French and English interface, French by default

## Stack

- PHP 8.5, Laravel 13, MySQL
- Inertia 3, React 19, TypeScript, Tailwind CSS 4
- Authentication from the Laravel React starter kit (Fortify)
- Pest, PHPStan (Larastan level 7), Pint, GitHub Actions

## Getting started

```bash
git clone https://github.com/sydris18/hotel-booking.git
cd hotel-booking
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a `hotel_booking` database in MySQL, check the `DB_*` values in `.env`, then:

```bash
php artisan migrate --seed
composer run dev
```

The app runs on http://localhost:8000. `composer run dev` also starts Vite and the queue worker. Emails are written to `storage/logs/laravel.log`.

Demo accounts (password: `password`):

| Role       | Email             |
| ---------- | ----------------- |
| Front desk | admin@example.com |
| Guest      | guest@example.com |

## Tests

```bash
php artisan test
composer ci:check   # lint, types, static analysis and tests, as in CI
```

## How availability works

Customers book a room type ("Double Vue Mer"), not a specific room. A booking is always attached to a physical room, picked when the booking is created.

A stay covers nights, not days: arriving on the 10th and leaving on the 12th means the nights of the 10th and 11th. Two bookings overlap when

```
existing.check_in < new.check_out  AND  existing.check_out > new.check_in
```

so a guest can arrive on the day another one leaves. This rule lives in `Booking::overlapping()` and is covered by `tests/Feature/AvailabilityTest.php`.

To avoid selling the same room twice when two people book at the same moment, `CreateBooking` locks the room type row (`SELECT ... FOR UPDATE`) inside a transaction before looking for a free room. The second request waits for the first one to commit, then sees the room as taken.

## Project structure

| Path                             | Content                                                        |
| -------------------------------- | -------------------------------------------------------------- |
| `app/Actions`                    | `CreateBooking`, `CancelBooking`                               |
| `app/Services/Availability.php`  | Free rooms and offers for a stay                               |
| `app/Support`                    | `Stay` and `SearchCriteria` value objects                      |
| `app/Models`                     | `Hotel`, `RoomType`, `Room`, `Rate`, `Booking`, `BookingNight` |
| `app/Policies/BookingPolicy.php` | Who can view or cancel a booking                               |
| `resources/js/pages`             | Inertia pages (public site, guest area, back office)           |
| `tests`                          | Pest tests                                                     |

Prices are stored in cents as integers. Each booking keeps the price of every night in `booking_nights`, so later rate changes never alter an existing booking.

## Translations

The interface is available in French (default) and English. Laravel's JSON translations are the single source: the keys are the English strings and `lang/fr.json` holds the French text. A key missing from a file is shown as is, so the app never needs English entries.

- `SetLocale` reads the language picked by the visitor from the session, `/locale/{locale}` changes it.
- `HandleInertiaRequests` shares the current locale and its translations with React, as a `once` prop so they are sent on the first visit only.
- On the React side, `t()` and `tc()` in `resources/js/lib/i18n.ts` work like Laravel's `__()` and `trans_choice()`. Dates and prices are formatted with `Intl` in the current locale.
- Validation messages come from [laravel-lang](https://laravel-lang.com), the booking confirmation email is sent in the language used when booking.

## Ideas for later

- Online payment with a deposit
- Admin screens to edit hotels, room types and rates
- Channel manager style sync with external booking platforms
