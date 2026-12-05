<?php

namespace App\Http\Requests\Tour;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TourOverviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:120',
            ],

            'badge' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'required',
                'string',
                'max:225',
            ],

            'highlights' => [
                'required',
                'string',
            ],

            'inclusions' => [
                'required',
                'string',
            ],

            'exclusions' => [
                'nullable',
                'string',
            ],

            'terms_and_conditions' => [
                'required',
                'string',
            ],

            'category' => [
                'required',
                'in:domestic,inbound,outbound',
            ],

            'duration' => [
                'required',
                'integer',
                'min:1',
            ],

            'itinerary_type' => [
                'required',
                'in:round_trip,tri_city,multi_city,one_way',
            ],

            'booking_deadline' => [
                'nullable',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // Name
            'name.required' => 'Tour name is required.',
            'name.string' => 'Tour name must be a valid text.',
            'name.max' => 'Tour name may not exceed 120 characters.',

            // Badge
            'badge.string' => 'Badge must be a valid text.',
            'badge.max' => 'Badge may not exceed 100 characters.',

            // Description
            'description.required' => 'Tour description is required.',
            'description.string' => 'Tour description must be a valid text.',
            'description.max' => 'Tour description may not exceed 225 characters.',

            // Highlights
            'highlights.required' => 'Tour highlights are required.',
            'highlights.string' => 'Tour highlights must be a valid text.',

            // Inclusions
            'inclusions.required' => 'Tour inclusions are required.',
            'inclusions.string' => 'Tour inclusions must be a valid text.',

            // Exclusions
            'exclusions.string' => 'Tour exclusions must be a valid text.',

            // Terms
            'terms_and_conditions.required' => 'Terms and conditions are required.',
            'terms_and_conditions.string' => 'Terms and conditions must be a valid text.',

            // Category
            'category.required' => 'Tour category is required.',
            'category.in' => 'Please select a valid tour category.',

            // Duration
            'duration.required' => 'Tour duration is required.',
            'duration.integer' => 'Tour duration must be a valid number of days.',
            'duration.min' => 'Tour duration must be at least 1 day.',

            // Itinerary type
            'itinerary_type.required' => 'Itinerary type is required.',
            'itinerary_type.in' => 'Please select a valid itinerary type.',

            // Booking deadline
            'booking_deadline.date' => 'Booking deadline must be a date.',
        ];
    }
}
