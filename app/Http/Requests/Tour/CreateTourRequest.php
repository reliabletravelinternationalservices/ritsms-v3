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
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:225',
            ],

            'category' => [
                'nullable',
                Rule::enum(Category::class),
            ],

            'highlights' => [
                'nullable',
                'string',
            ],

            'inclusions' => [
                'nullable',
                'string',
            ],

            'exclusions' => [
                'nullable',
                'string',
            ],

            'policies' => [
                'nullable',
                'string',
            ],

            'duration' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'itinerary_type' => [
                'nullable',
                Rule::enum(ItineraryType::class),
            ],

            'existing_thumbnail' => [
                'nullable',
                'string',
            ],

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'remove_thumbnail' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            // Name
            'name.required' => 'Tour name is required.',
            'name.string' => 'Tour name must be valid text.',
            'name.max' => 'Tour name may not exceed 120 characters.',

            // Description
            'description.string' => 'Tour description must be valid text.',
            'description.max' => 'Tour description may not exceed 225 characters.',

            // Highlights
            'highlights.string' => 'Tour highlights must be valid text.',

            // Inclusions
            'inclusions.string' => 'Tour inclusions must be valid text.',

            // Exclusions
            'exclusions.string' => 'Tour exclusions must be valid text.',

            // Terms and conditions
            'policies.string' => 'Terms and conditions must be valid text.',

            // Category
            'category.in' => 'Please select a valid tour category.',

            // Duration
            'duration.integer' => 'Tour duration must be a valid number of days.',
            'duration.min' => 'Tour duration must be at least 1 day.',

            // Itinerary type
            'itinerary_type.in' => 'Please select a valid itinerary type.',
        ];
    }
}
