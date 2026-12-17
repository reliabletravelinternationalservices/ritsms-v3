<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

use Illuminate\Http\UploadedFile;

class HotelData
{
    /**
     * @param array<int, array{
     *     assetId: ?string,
     *     name: string,
     *     type: 'new'|'existing',
     *     sort_order: int,
     *     file: ?UploadedFile
     * }>|null $images
     */
    public function __construct(
        public readonly ?string $body,
        public readonly ?array $images,
        public readonly ?array $removeAssetIds,
    ) {}

    /**
     * Create a HotelData instance from validated request data.
     *
     * @param array<string, mixed> $data
     */
    public static function from(array $data): self
    {
        return new self(
            body: $data['body'],
            images: $data['images'] ?? null,
            removeAssetIds: $data['removeAssetIds'] ?? null,
        );
    }

    /**
     * Convert the DTO into an array.
     *
     * @return array{
     *     body: ?string,
     *     images: ?array
     * }
     */
    public function toArray(): array
    {
        return [
            'body' => $this->body,
            'images' => $this->images,
            'removeAssetIds' => $this->removeAssetIds,
        ];
    }
}
