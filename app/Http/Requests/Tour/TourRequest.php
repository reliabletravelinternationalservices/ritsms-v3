<?php

namespace App\Http\Requests\Tour;

use Illuminate\Foundation\Http\FormRequest;

class TourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'overview.name' => [
                'required',
                'string',
                'max:120',
            ],

            'overview.badge' => [
                'nullable',
                'string',
                'max:100',
            ],

            'overview.description' => [
                'required',
                'string',
                'max:225',
            ],

            'overview.highlights' => [
                'required',
                'string',
            ],

            'overview.inclusions' => [
                'required',
                'string',
            ],

            'overview.exclusions' => [
                'nullable',
                'string',
            ],

            'overview.terms_and_conditions' => [
                'required',
                'string',
            ],

            'overview.category' => [
                'required',
                'in:domestic,inbound,outbound',
            ],

            'overview.duration' => [
                'required',
                'integer',
                'min:1',
            ],

            'overview.itinerary_type' => [
                'required',
                'in:round_trip,tri_city,multi_city,one_way',
            ],

            'overview.booking_deadline' => [
                'nullable',
                'date',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // Name
            'overview.name.required' => 'Tour name is required.',
            'overview.name.string' => 'Tour name must be valid text.',
            'overview.name.max' => 'Tour name may not exceed 120 characters.',

            // Badge
            'overview.badge.string' => 'Badge must be valid text.',
            'overview.badge.max' => 'Badge may not exceed 100 characters.',

            // Description
            'overview.description.required' => 'Tour description is required.',
            'overview.description.string' => 'Tour description must be valid text.',
            'overview.description.max' => 'Tour description may not exceed 225 characters.',

            // Highlights
            'overview.highlights.required' => 'Tour highlights are required.',
            'overview.highlights.string' => 'Tour highlights must be valid text.',

            // Inclusions
            'overview.inclusions.required' => 'Tour inclusions are required.',
            'overview.inclusions.string' => 'Tour inclusions must be valid text.',

            // Exclusions
            'overview.exclusions.string' => 'Tour exclusions must be valid text.',

            // Terms and conditions
            'overview.terms_and_conditions.required' => 'Terms and conditions are required.',
            'overview.terms_and_conditions.string' => 'Terms and conditions must be valid text.',

            // Category
            'overview.category.required' => 'Tour category is required.',
            'overview.category.in' => 'Please select a valid tour category.',

            // Duration
            'overview.duration.required' => 'Tour duration is required.',
            'overview.duration.integer' => 'Tour duration must be a valid number of days.',
            'overview.duration.min' => 'Tour duration must be at least 1 day.',

            // Itinerary type
            'overview.itinerary_type.required' => 'Itinerary type is required.',
            'overview.itinerary_type.in' => 'Please select a valid itinerary type.',

            // Booking deadline
            'overview.booking_deadline.date' => 'Booking deadline must be a valid date.',
        ];
    }
}
