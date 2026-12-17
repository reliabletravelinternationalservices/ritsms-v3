<?php

declare(strict_types=1);

namespace App\Services\Tour;

use App\DTOs\Tours\AssetData;
use App\DTOs\Tours\ItineraryData;
use App\Enums\Storage\Collection;
use App\Enums\Storage\Directory;
use App\Enums\Storage\Disk;
use App\Models\Media;
use App\Models\Tour;
use App\Services\Media\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssetService
{

    public function __construct(
        private readonly MediaService $service,
    ) {}


    public function update(Tour $tour, array $data): Tour
    {
        $data = AssetData::from($data);

        // Remove selected assets once.
        if (!empty($data->removeAssetIds)) {
            $tour->media()
                ->whereIn('id', $data->removeAssetIds)
                ->get()
                ->each(fn(Media $media) => $this->service->delete($media));
        }

        // IMAGES
        foreach ($data->images ?? [] as $image) {
            if ($image['type'] === 'new') {
                $this->service->store(
                    directory: Directory::TOURS,
                    file: $image['file'],
                    collection: Collection::GALLERY,
                    model: $tour,
                    disk: Disk::PUBLIC,
                    sort_order: (int) $image['sort_order'],
                    name: $image['name'],
                );

                continue;
            }

            $tour->images()
                ->whereKey($image['assetId'])
                ->update([
                    'name' => $image['name'],
                    'sort_order' => $image['sort_order'],
                ]);
        }

        // VIDEO
        if ($data->video !== null) {
            $video = $data->video;

            if ($video['type'] === 'new') {
                $this->service->store(
                    directory: Directory::TOURS,
                    file: $video['file'],
                    collection: Collection::PROMOTIONAL_VIDEO,
                    model: $tour,
                    disk: Disk::PUBLIC,
                    sort_order: (int) $video['sort_order'],
                    name: $video['name'],
                );
            } else {
                $tour->video()
                    ->whereKey($video['assetId'])
                    ->update([
                        'name' => $video['name'],
                        'sort_order' => $video['sort_order'],
                    ]);
            }
        }

        return $tour->load(['images', 'video']);
    }
}
