<?php

namespace App\Http\Requests\Tour;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TourItineraryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'itinerary' => [
                'present',
                'array',
            ],

            'itinerary.*.id' => [
                'nullable',
                'integer',
                'exists:itineraries,id',
            ],

            'itinerary.*.day_no' => [
                'required',
                'integer',
                'min:1',
            ],

            'itinerary.*.title' => [
                'required',
                'string',
                'max:255',
            ],

            'itinerary.*.activities' => [
                'nullable',
                'string',
            ],
        ];
    }
}
