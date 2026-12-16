<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

use Illuminate\Http\UploadedFile;

class AssetData
{
    public function __construct(
        public readonly array $existingImageNames,
        public readonly ?array $images,
        public readonly ?array $imageNames,
        public readonly array $imageOrder,
        public readonly ?array $removeImageIds,
        public readonly ?UploadedFile $video,
        public readonly ?string $videoName,
        public readonly bool $removeVideo,
    ) {}

    /**
     * Create an AssetData instance from validated request data.
     *
     * @param array<string, mixed> $data
     */
    public static function from(array $data): self
    {
        return new self(
            existingImageNames: $data['existing_image_names'] ?? [],
            images: $data['images'] ?? null,
            imageNames: $data['image_names'] ?? null,
            imageOrder: $data['image_order'] ?? [],
            removeImageIds: isset($data['remove_image_ids'])
                ? array_map('intval', $data['remove_image_ids'])
                : null,
            video: $data['video'] ?? null,
            videoName: $data['video_name'] ?? null,
            removeVideo: (bool) ($data['remove_video'] ?? false),
        );
    }

    /**
     * Convert the DTO into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'existing_image_names' => $this->existingImageNames,
            'images' => $this->images,
            'image_names' => $this->imageNames,
            'image_order' => $this->imageOrder,
            'remove_image_ids' => $this->removeImageIds,
            'video' => $this->video,
            'video_name' => $this->videoName,
            'remove_video' => $this->removeVideo,
        ];
    }
}
