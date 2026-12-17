<?php

declare(strict_types=1);

namespace App\Http\Requests\Tour;

use App\Enums\User\Role;
use App\Settings\MediaSettings;
use FFMpeg\FFProbe;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TourAssetRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth('web')->check()
            && in_array(
                auth('web')->user()->role,
                [Role::ADMIN, Role::AGENT],
            );
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */


    public function rules(): array
    {
        return [
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['required', 'array'],
            'images.*.assetId' => ['nullable', 'integer', 'min:1'],
            'images.*.name' => ['required', 'string', 'max:255'],
            'images.*.type' => ['required', 'in:new,existing'],
            'images.*.sort_order' => ['required', 'integer', 'min:0'],
            'images.*.file' => [
                'nullable',
                'required_if:images.*.type,new',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'video' => ['nullable', 'array'],
            'video.assetId' => ['nullable', 'integer', 'min:1'],
            'video.name' => ['required_with:video', 'string', 'max:255'],
            'video.type' => ['required_with:video', 'in:new,existing'],
            'video.sort_order' => ['required_with:video', 'integer', 'min:0'],
            'video.file' => [
                'nullable',
                'required_if:video.type,new',
                'file',
                'mimes:mp4,mov,webm',
                'max:102400',
            ],

            'removeAssetIds' => ['nullable', 'array', 'max:20'],
            'removeAssetIds.*' => ['required', 'integer', 'min:1', 'distinct'],
        ];
    }
}
