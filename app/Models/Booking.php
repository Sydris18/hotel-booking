<?php

namespace App\Models;

use App\Casts\DateOnly;
use App\Enums\BookingStatus;
use App\Support\Stay;
use Carbon\CarbonImmutable;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $reference
 * @property int|null $user_id
 * @property int $hotel_id
 * @property int $room_type_id
 * @property int $room_id
 * @property string $guest_name
 * @property string $guest_email
 * @property CarbonImmutable $check_in
 * @property CarbonImmutable $check_out
 * @property int $guests
 * @property int $total_price
 * @property BookingStatus $status
 * @property CarbonImmutable|null $cancelled_at
 * @property CarbonImmutable|null $created_at
 * @property CarbonImmutable|null $updated_at
 */
#[Fillable([
    'reference', 'user_id', 'hotel_id', 'room_type_id', 'room_id',
    'guest_name', 'guest_email', 'check_in', 'check_out', 'guests',
    'total_price', 'status', 'cancelled_at',
])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in' => DateOnly::class,
            'check_out' => DateOnly::class,
            'status' => BookingStatus::class,
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'HB'.Str::upper(Str::random(8));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Hotel, $this>
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * @return BelongsTo<RoomType, $this>
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * @return HasMany<BookingNight, $this>
     */
    public function nights(): HasMany
    {
        return $this->hasMany(BookingNight::class)->orderBy('date');
    }

    /**
     * @param  Builder<Booking>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status', BookingStatus::Confirmed);
    }

    /**
     * Bookings sharing at least one night with the stay.
     *
     * Check-out day is not a night, so back-to-back stays do not overlap.
     *
     * @param  Builder<Booking>  $query
     */
    #[Scope]
    protected function overlapping(Builder $query, Stay $stay): void
    {
        $query->where('check_in', '<', $stay->checkOut->toDateString())
            ->where('check_out', '>', $stay->checkIn->toDateString());
    }

    public function stay(): Stay
    {
        return new Stay($this->check_in, $this->check_out);
    }

    public function isCancellable(): bool
    {
        return $this->status === BookingStatus::Confirmed
            && $this->check_in->isAfter(today());
    }
}
