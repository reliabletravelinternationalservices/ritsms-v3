<?php

declare(strict_types=1);

namespace App\Services\Tour;

use App\DTOs\Tours\HotelData;
use App\Enums\Storage\Collection;
use App\Enums\Storage\Directory;
use App\Enums\Storage\Disk;
use App\Models\Media;
use App\Models\Tour;
use App\Services\Media\MediaService;
use Illuminate\Support\Facades\DB;

class HotelService
{
    public function __construct(
        private readonly MediaService $mediaService,
    ) {}

    public function update(Tour $tour, array $data): Tour
    {
        $data = HotelData::from($data);

        return DB::transaction(function () use ($tour, $data): Tour {

            // Create hotel if it doesn't exist.
            $hotel = $tour->hotel()->firstOrCreate([]);

            $hotel->update([
                'body' => $data->body,
            ]);

            // Remove selected assets.
            foreach ($data->removeAssetIds ?? [] as $assetId) {
                $media = $hotel->images()
                    ->whereKey($assetId)
                    ->first();

                if ($media) {
                    $this->mediaService->delete($media);
                }
            }

            // Process gallery images.
            foreach ($data->images ?? [] as $image) {

                if ($image['type'] === 'new') {
                    $this->mediaService->store(
                        directory: Directory::HOTEL,
                        file: $image['file'],
                        collection: Collection::GALLERY,
                        model: $hotel,
                        disk: Disk::PUBLIC,
                        sort_order: (int) $image['sort_order'],
                        name: $image['name'],
                    );

                    continue;
                }

                // Update existing gallery image.
                $hotel->images()
                    ->whereKey($image['assetId'])
                    ->update([
                        'name' => $image['name'],
                        'sort_order' => (int) $image['sort_order'],
                    ]);
            }

            return $tour->load('hotel.images');
        });
    }
}
