<?php

namespace App\Http\Requests\Tour;

use App\Enums\User\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TourScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('web')->check() && in_array(auth('web')->user()->role, [Role::ADMIN, Role::AGENT]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'schedules' => [
                'required',
                'array',
            ],

            'schedules.*.id' => [
                'nullable',
                'integer',
                'exists:schedules,id',
            ],

            'schedules.*.departure_date' => [
                'required',
                'date_format:Y-m-d',
            ],

            'schedules.*.return_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:schedules.*.departure_date',
            ],

            'schedules.*.price' => [
                'required',
                'numeric',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'schedules.required' => 'At least one schedule is required.',
            'schedules.*.departure_date.required' => 'Departure date is required.',
            'schedules.*.return_date.required' => 'Return date is required.',
            'schedules.*.return_date.after_or_equal' => 'Return date must be on or after departure date.',
            'schedules.*.price.required' => 'Schedule price is required.',
            'schedules.*.price.min' => 'Schedule price cannot be negative.',
        ];
    }
}
