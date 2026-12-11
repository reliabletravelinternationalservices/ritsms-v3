<?php

namespace App\Http\Requests\Tour;

use App\Enums\Tour\Category;
use App\Enums\Tour\State;
use App\Enums\Tour\Visibility;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourFilterRequest extends FormRequest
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
            // Search
            'search' => ['nullable', 'string', 'max:255'],

            // Filters
            'destination' => ['nullable', 'string', 'max:255'],
            'category' => [
                'nullable',
                'string',
                Rule::enum(Category::class),
            ],
            'state' => [
                'nullable',
                'string',
                Rule::enum(State::class),
            ],
            'visibility' => [
                'nullable',
                'string',
                Rule::enum(Visibility::class),
            ],

            // Pagination
            'page' => ['nullable', 'integer', 'min:1'],
            'perPage' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
