<?php

namespace App\Http\Requests\Api\Package;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GetGroupedPackageRequest extends FormRequest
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
            'isInbound'  => ['sometimes', 'boolean'],
            'isOutbound' => ['sometimes', 'boolean'],
            'isFeatured' => ['sometimes', 'boolean'],

            'title'   => ['nullable', 'string', 'max:150'],
            'perPage' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page'    => ['nullable', 'integer', 'min:1'],
        ];
    }



    protected function prepareForValidation(): void
    {
        $booleanFields = [
            'isInbound',
            'isOutbound',
            'isFeatured',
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
