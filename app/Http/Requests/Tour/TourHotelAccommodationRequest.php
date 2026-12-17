<?php

namespace App\Http\Requests\Tour;

use App\Enums\User\Role;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TourHotelAccommodationRequest extends FormRequest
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
            'body' => [
                'nullable',
                'string',
            ],

            'images' => [
                'nullable',
                'array',
            ],

            'images.*.assetId' => [
                'nullable',
                'integer',
                'exists:media,id',
            ],

            'images.*.name' => [
                'required',
                'string',
                'max:255',
            ],

            'images.*.type' => [
                'required',
                'string',
                'in:new,existing',
            ],

            'images.*.sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'images.*.file' => [
                'required_if:images.*.type,new',
                'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'removeAssetIds' => ['nullable', 'array', 'max:20'],
            'removeAssetIds.*' => ['required', 'integer', 'min:1', 'distinct'],
        ];
    }
}
