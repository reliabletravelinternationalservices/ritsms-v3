<?php

namespace App\Http\Requests\Api\Package;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetPackagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Destination filter
            'destination' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            // Duration filter
            'duration' => [
                'sometimes',
                'nullable',
                'string',
                'max:100',
            ],

            // Package name search
            'name' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
            ],

            'isForeignOnly' => [
                'sometimes',
                'required',
            ],
            // Price range filters
            'priceRange' => [
                'sometimes',
                'nullable',
                'array',
            ],

            'priceRange.min' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
                'required_with:priceRange.max',
                'lte:priceRange.max',
            ],

            'priceRange.max' => [
                'sometimes',
                'nullable',
                'numeric',
                'min:0',
                'gte:priceRange.min',
            ],

            // Pagination
            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'perPage' => [
                'sometimes',
                'integer',
                'min:1',
                'max:100',
            ],

            // Package group filter
            'groupID' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
                Rule::exists('package_groups', 'id'),
            ],
        ];
    }


    protected function prepareForValidation(): void
    {
        $booleanFields = [
            'isForeignOnly',
        ];

        $data = [];

        foreach ($booleanFields as $field) {
            if ($this->has($field)) {
                $value = filter_var(
                    $this->input($field),
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                );

                if ($value !== null) {
                    $data[$field] = $value;
                }
            }
        }

        $this->merge($data);
    }
}
