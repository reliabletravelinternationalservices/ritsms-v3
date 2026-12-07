<?php

declare(strict_types=1);

namespace App\Http\Requests\Tour;

use App\Enums\Tour\Category;
use App\Enums\Tour\ItineraryType;
use App\Enums\User\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateTourRequest extends FormRequest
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
            'overview.name' => [
                'required',
                'string',
                'max:255',
            ],

            'overview.badge' => [
                'nullable',
                'string',
                'max:100',
            ],

            'overview.description' => [
                'nullable',
                'string',
                'max:225',
            ],

            'overview.category' => [
                'nullable',
                Rule::enum(Category::class),
            ],

            'overview.highlights' => [
                'nullable',
                'string',
            ],

            'overview.inclusions' => [
                'nullable',
                'string',
            ],

            'overview.exclusions' => [
                'nullable',
                'string',
            ],

            'overview.terms_and_conditions' => [
                'nullable',
                'string',
            ],

            'overview.duration' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'overview.itinerary_type' => [
                'nullable',
                Rule::enum(ItineraryType::class),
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
            'overview.description.string' => 'Tour description must be valid text.',
            'overview.description.max' => 'Tour description may not exceed 225 characters.',

            // Highlights
            'overview.highlights.string' => 'Tour highlights must be valid text.',

            // Inclusions
            'overview.inclusions.string' => 'Tour inclusions must be valid text.',

            // Exclusions
            'overview.exclusions.string' => 'Tour exclusions must be valid text.',

            // Terms and conditions
            'overview.terms_and_conditions.string' => 'Terms and conditions must be valid text.',

            // Category
            'overview.category.in' => 'Please select a valid tour category.',

            // Duration
            'overview.duration.integer' => 'Tour duration must be a valid number of days.',
            'overview.duration.min' => 'Tour duration must be at least 1 day.',

            // Itinerary type
            'overview.itinerary_type.in' => 'Please select a valid itinerary type.',

            // Booking deadline
            'overview.booking_deadline.date' => 'Booking deadline must be a valid date.',
        ];
    }
}
