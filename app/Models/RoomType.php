<?php

namespace App\Models;

use App\Support\Stay;
use Database\Factories\RoomTypeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'capacity', 'base_price', 'description'])]
class RoomType extends Model
{
    /** @use HasFactory<RoomTypeFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Hotel, $this>
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * @return HasMany<Room, $this>
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }

    /**
     * @return HasMany<Rate, $this>
     */
    public function rates(): HasMany
    {
        return $this->hasMany(Rate::class);
    }

    /**
     * Price of each night of the stay, keyed by date.
     *
     * A rate set for a specific date overrides the base price.
     * Eager load "rates" (filtered on the stay) to avoid one query per room type.
     *
     * @return array<string, int>
     */
    public function nightlyPrices(Stay $stay): array
    {
        $dates = $stay->dates();

        $rates = $this->relationLoaded('rates')
            ? $this->rates
            : $this->rates()->whereIn('date', $dates)->get();

        $overrides = $rates->mapWithKeys(fn (Rate $rate) => [$rate->date->toDateString() => $rate->price]);

        $prices = [];

        foreach ($dates as $date) {
            $prices[$date] = (int) $overrides->get($date, $this->base_price);
        }

        return $prices;
    }
}
