<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Throwable;

/**
 * Search parameters read from the query string.
 *
 * Search pages should never fail on a bad URL, so invalid values fall back
 * to sensible defaults instead of raising validation errors.
 */
final readonly class SearchCriteria
{
    public const int MAX_NIGHTS = 30;

    public const int MAX_GUESTS = 8;

    public function __construct(
        public Stay $stay,
        public int $guests,
        public ?string $city = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        $checkIn = self::parseDate($request->query('check_in'));

        if ($checkIn === null || $checkIn->isBefore(today())) {
            $checkIn = today()->addDay();
        }

        $checkOut = self::parseDate($request->query('check_out'));
        $nights = $checkOut === null ? 0 : (int) $checkIn->diffInDays($checkOut, false);

        if ($nights < 1 || $nights > self::MAX_NIGHTS) {
            $checkOut = $checkIn->addDays(2);
        }

        $guests = (int) $request->query('guests', '2');
        $city = $request->query('city');

        return new self(
            stay: new Stay($checkIn, $checkOut),
            guests: max(1, min(self::MAX_GUESTS, $guests)),
            city: is_string($city) && $city !== '' ? $city : null,
        );
    }

    /**
     * @return array{check_in: string, check_out: string, guests: int, city: string|null}
     */
    public function toArray(): array
    {
        return [
            'check_in' => $this->stay->checkIn->toDateString(),
            'check_out' => $this->stay->checkOut->toDateString(),
            'guests' => $this->guests,
            'city' => $this->city,
        ];
    }

    private static function parseDate(mixed $value): ?CarbonImmutable
    {
        if (! is_string($value) || $value === '') {
            return null;
        }

        try {
            return CarbonImmutable::createFromFormat('Y-m-d', $value)?->startOfDay();
        } catch (Throwable) {
            return null;
        }
    }
}
