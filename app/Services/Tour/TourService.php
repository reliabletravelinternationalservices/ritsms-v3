<?php

declare(strict_types=1);

namespace App\Services\Tour;

use App\Data\ItineraryData;
use App\DTOs\Filters\FilterData;
use App\DTOs\Tours\OverviewData;
use App\Enums\Generators\CodePrefix;
use App\Enums\Storage\Collection;
use App\Enums\Storage\Directory;
use App\Enums\Storage\Disk;
use App\Enums\Tour\State;
use App\Enums\Tour\Visibility;
use App\Models\Tour;
use App\Services\Media\MediaService;
use App\Services\Storage\FileService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TourService
{
    public function __construct(protected readonly MediaService $mediaService) {}
    public function createTour(array $data): Tour
    {
        $data = OverviewData::from($data);

        $tour = DB::transaction(fn() => Tour::create([
            ...$data->toArray(),
            'code' => generateCode(CodePrefix::TOUR, Tour::class),
            'slug' => generateSlug($data->name, Tour::class),
        ]));

        if ($data->thumbnail) {
            $this->mediaService->store(
                directory: Directory::TOURS,
                collection: Collection::THUMBNAIL,
                file: $data->thumbnail,
                model: $tour,
            );
        }

        return $tour->load('thumbnail');
    }

    public function updateTour(Tour $tour, array $data): Tour
    {
        $data = OverviewData::from($data);

        DB::transaction(function () use ($tour, $data): void {
            $tour->update($data->toArray());
        });

        if ($data->thumbnail) {

            $existingThumbnail = $tour->thumbnail;

            $this->mediaService->update(
                directory: Directory::TOURS,
                collection: Collection::THUMBNAIL,
                file: $data->thumbnail,
                model: $tour,
                removedMediaIds: $existingThumbnail
                    ? [$existingThumbnail->id]
                    : [],
            );
        }

        return $tour->load('thumbnail');
    }

    public function getTours(array $filters = [])
    {
        $filters = FilterData::from($filters);
        $search = trim($filters->search ?? '');
        $destination = trim($filters->destination ?? '');

        return Tour::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($destination !== '', function ($query) use ($destination) {
                $query->whereHas('destinations', function ($query) use ($destination) {
                    $query->where(function ($query) use ($destination) {
                        $query->where('destinations.slug', $destination);

                        if (ctype_digit($destination)) {
                            $query->orWhere('destinations.id', (int) $destination);
                        }
                    });
                });
            })
            ->when($filters->category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->when($filters->state, function ($query, $state) {
                $query->where('state', $state);
            })
            ->when($filters->visibility, function ($query, $visibility) {
                $query->where('visibility', $visibility);
            })
            ->latest()
            ->paginate(
                perPage: $filters->perPage ?? 10,
                page: $filters->page ?? 1,
            )
            ->withQueryString();
    }


    /*
    |------------------------------------------------------------------------------------------
    | DELETE & RESTORE TOUR
    |------------------------------------------------------------------------------------------

    /*
    |--------------------------------------------------------------------------------------
    | UPDATE MEDIA ORDER
    |--------------------------------------------------------------------------------------
    */
    public function updateMediaOrder(Tour $tour, array $data)
    {
        $orderedMedia = collect($data)
            ->filter(fn($item) => isset($item['id']))
            ->keyBy('id');

        if ($orderedMedia->isNotEmpty()) {
            $media = $tour->media()->whereIn('id', $orderedMedia->keys()->all())->get()->keyBy('id');

            foreach ($orderedMedia as $id => $order) {
                if (! isset($media[$id])) {
                    continue;
                }

                $media[$id]->update([
                    'order_number' => (int) $order['order_number'],
                ]);
            }
        }
    }

    /*
    |--------------------------------------------------------------------------------------
    | DELETE MEDIA BY ID
    |--------------------------------------------------------------------------------------
    */
    // public function deleteMediaById(Tour $tour, array $data)
    // {
    //     $media = $tour->media()->whereIn('id', $data)->get();
    //     $tour->media()->whereIn('id', $data)->delete();

    //     foreach ($media as $item) {
    //         if ($item->type === 'image') {
    //             $this->mediaService->deleteImage($item->file_path, $item->disk);

    //             continue;
    //         }

    //         if ($item->type === 'video') {
    //             $this->mediaService->deleteVideo($item->file_path, $item->disk);

    //             continue;
    //         }

    //         $this->mediaService->delete($item->file_path, $item->disk);
    //     }
    // }

    /*
    |------------------------------------------------------------------------------------------
    | GET TOURS
    |------------------------------------------------------------------------------------------
    */

    public function getTourBySlug(string $slug, array $relationships)
    {
        return Tour::with($relationships)
            ->where('slug', $slug)
            ->whereNull('deleted_at')
            ->firstOrFail();
    }

    /*
    |------------------------------------------------------------------------------------------
    | GET TOUR STATS
    |------------------------------------------------------------------------------------------
    */

    public function getTotalTourCount(): int
    {
        return Tour::count() ?? 0;
    }

    public function getTotalTourPublished(): int
    {
        return Tour::where('state', State::PUBLISHED)
            ->where('visibility', Visibility::PUBLIC)
            ->count();
    }

    public function getTotalTourPrivate(): int
    {
        return Tour::where('state', State::PUBLISHED)
            ->where('visibility', Visibility::PRIVATE)
            ->count();
    }

    public function getTotalTourDraft(): int
    {
        return Tour::where('state', State::DRAFT)
            ->count();
    }

    public function getTotalTourArchived(): int
    {
        return Tour::withTrashed()
            ->where('state', State::ARCHIVED)
            ->count();
    }
}
