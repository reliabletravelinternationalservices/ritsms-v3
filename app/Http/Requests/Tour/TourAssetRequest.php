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
            // --------------------------------------------------
            // EXISTING IMAGE NAMES
            // --------------------------------------------------

            'existing_image_names' => [
                'sometimes',
                'array',
            ],

            'existing_image_names.*' => [
                'required',
                'string',
                'max:255',
            ],

            // --------------------------------------------------
            // NEW GALLERY IMAGES
            // --------------------------------------------------

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],

            'image_names' => [
                'nullable',
                'array',
                'required_with:images',
            ],

            'image_names.*' => [
                'required',
                'string',
                'max:255',
            ],

            // --------------------------------------------------
            // IMAGE ORDER
            // --------------------------------------------------

            /*
             * Contains the final gallery order.
             *
             * Existing image:
             * existing:12
             *
             * New image:
             * new:abc123
             *
             * The order of this array determines sort_order.
             */

            'image_order' => [
                'present',
                'array',
                'max:10',
            ],

            'image_order.*' => [
                'required',
                'string',
                'distinct',
                'regex:/^(existing:\d+|new:[A-Za-z0-9_-]+)$/',
            ],

            // --------------------------------------------------
            // REMOVE EXISTING IMAGES
            // --------------------------------------------------

            'remove_image_ids' => [
                'nullable',
                'array',
            ],

            'remove_image_ids.*' => [
                'required',
                'integer',
                'distinct',
                'min:1',
            ],

            // --------------------------------------------------
            // PROMOTIONAL VIDEO
            // --------------------------------------------------

            'video' => [
                'nullable',
                'file',
                'mimes:mp4,mov,webm',
                'max:' . MediaSettings::MAX_VIDEO_UPLOAD_SIZE,
            ],

            'video_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'remove_video' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    /**
     * Perform additional validation after the regular rules.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $this->validateImageOrder($validator);

                $this->validateVideoDuration($validator);
            },
        ];
    }

    /**
     * Validate the relationship between uploaded files
     * and the submitted gallery order.
     */
    private function validateImageOrder(Validator $validator): void
    {
        if ($validator->errors()->has('image_order')) {
            return;
        }

        $imageOrder = $this->input('image_order', []);

        if (! is_array($imageOrder)) {
            return;
        }

        // Count new image identifiers in the final gallery.
        $newImageCount = collect($imageOrder)
            ->filter(fn(string $key) => str_starts_with($key, 'new:'))
            ->count();

        // Count uploaded image files.
        $uploadedImages = $this->file('images', []);

        $uploadedImageCount = is_array($uploadedImages)
            ? count($uploadedImages)
            : 0;

        if ($newImageCount !== $uploadedImageCount) {
            $validator->errors()->add(
                'image_order',
                'The image order does not match the uploaded images.',
            );
        }

        // Ensure removed images are not included in the final order.
        $removedImageIds = collect(
            $this->input('remove_image_ids', []),
        )->map(fn($id) => (int) $id);

        $orderedExistingIds = collect($imageOrder)
            ->filter(fn(string $key) => str_starts_with($key, 'existing:'))
            ->map(fn(string $key) => (int) substr($key, 9));

        if ($removedImageIds->intersect($orderedExistingIds)->isNotEmpty()) {
            $validator->errors()->add(
                'image_order',
                'Removed images cannot be included in the gallery order.',
            );
        }
    }

    /**
     * Validate the uploaded promotional video's duration.
     */
    private function validateVideoDuration(Validator $validator): void
    {
        $video = $this->file('video');

        if (! $video || $validator->errors()->has('video')) {
            return;
        }

        $duration = FFProbe::create()
            ->format($video->getRealPath())
            ->get('duration');

        if (
            $duration === false ||
            (float) $duration > MediaSettings::MAX_VIDEO_DURATION
        ) {
            $validator->errors()->add(
                'video',
                'The promotional video must not exceed '
                    . MediaSettings::MAX_VIDEO_DURATION
                    . ' seconds.',
            );
        }
    }
}
