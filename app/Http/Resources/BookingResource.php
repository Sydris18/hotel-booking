<?php

namespace App\Http\Resources;

use App\Models\Booking;
use App\Models\BookingNight;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Booking
 */
class BookingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'reference' => $this->reference,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'check_in' => $this->check_in->toDateString(),
            'check_out' => $this->check_out->toDateString(),
            'nights' => $this->stay()->nights(),
            'guests' => $this->guests,
            'guest_name' => $this->guest_name,
            'guest_email' => $this->guest_email,
            'total_price' => $this->total_price,
            'can_cancel' => (bool) $request->user()?->can('cancel', $this->resource),
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'hotel' => $this->whenLoaded('hotel', fn () => [
                'name' => $this->hotel->name,
                'slug' => $this->hotel->slug,
                'city' => $this->hotel->city,
                'address' => $this->hotel->address,
            ]),
            'room_type' => $this->whenLoaded('roomType', fn () => $this->roomType->name),
            'room' => $this->whenLoaded('room', fn () => $this->room->number),
            'price_breakdown' => $this->whenLoaded('nights', fn () => $this->nights->map(fn (BookingNight $night) => [
                'date' => $night->date->toDateString(),
                'price' => $night->price,
            ])),
        ];
    }
}
