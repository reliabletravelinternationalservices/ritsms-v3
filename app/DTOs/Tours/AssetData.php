<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

use Illuminate\Http\UploadedFile;

class AssetData
{
    public function __construct(
        public readonly ?array $images,
        public readonly ?array $video,
    ) {}

    /**
     * Create an AssetData instance from validated request data.
     *
     * @param array<string, mixed> $data
     */
    public static function from(array $data): self
    {
        return new self(
            images: isset($data['images']) ? $data['images'] : null,
            video: isset($data['video']) ? $data['video'] : null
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
            'images' => $this->images,
            'video' => $this->video,
        ];
    }
}
