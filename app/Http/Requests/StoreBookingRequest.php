<?php

namespace App\Http\Requests;

use App\Models\RoomType;
use App\Support\SearchCriteria;
use App\Support\Stay;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.SearchCriteria::MAX_GUESTS],
            'guest_name' => ['required', 'string', 'max:100'],
            'guest_email' => ['required', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'check_in' => __('check-in date'),
            'check_out' => __('check-out date'),
            'guests' => __('number of guests'),
            'guest_name' => __('full name'),
            'guest_email' => __('email address'),
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->hasAny(['check_in', 'check_out'])) {
                    return;
                }

                if ($this->stay()->nights() > SearchCriteria::MAX_NIGHTS) {
                    $validator->errors()->add('check_out', __('A stay cannot exceed :count nights.', ['count' => SearchCriteria::MAX_NIGHTS]));
                }
            },
        ];
    }

    public function stay(): Stay
    {
        return Stay::fromDates($this->string('check_in')->value(), $this->string('check_out')->value());
    }

    public function roomType(): RoomType
    {
        return RoomType::findOrFail($this->integer('room_type_id'));
    }
}
