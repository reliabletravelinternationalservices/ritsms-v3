<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

use Illuminate\Http\UploadedFile;

class AssetData
{
    /**
     * @param array<int, array{
     *     assetId: ?string,
     *     name: string,
     *     type: 'new'|'existing',
     *     sort_order: int,
     *     file: ?UploadedFile
     * }>|null $images
     * @param array{
     *     assetId: ?string,
     *     name: string,
     *     type: 'new'|'existing',
     *     sort_order: int,
     *     file: ?UploadedFile
     * }|null $video
     */
    public function __construct(
        public readonly ?array $images,
        public readonly ?array $video,
        public readonly ?array $removeAssetIds,
    ) {}

    /**
     * Create an AssetData instance from validated request data.
     *
     * @param array<string, mixed> $data
     */
    public static function from(array $data): self
    {
        return new self(
            images: $data['images'] ?? null,
            video: $data['video'] ?? null,
            removeAssetIds: $data['removeAssetIds'] ?? null
        );
    }

    /**
     * Convert the DTO into an array.
     *
     * @return array{
     *     images: ?array,
     *     video: ?array,
     *     removedAssetIds: ?array
     * }
     */
    public function toArray(): array
    {
        return [
            'images' => $this->images,
            'video' => $this->video,
            'removeAssetIds' => $this->removeAssetIds,
        ];
    }
}
