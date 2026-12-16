<?php

declare(strict_types=1);

namespace App\Services\Tour;

use App\DTOs\Tours\AssetData;
use App\DTOs\Tours\ItineraryData;
use App\Enums\Storage\Collection;
use App\Enums\Storage\Disk;
use App\Models\Media;
use App\Models\Tour;
use App\Services\Storage\MediaService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssetService
{

    public function __construct(
        private readonly MediaService $mediaService,
    ) {}

    public function update(Tour $tour, array $data): Tour
    {
        $asset = AssetData::from($data);

        return DB::transaction(function () use ($tour, $asset) {

            return $tour->refresh();
        });
    }
}
