<?php

namespace App\Repository\Package;

use App\Models\Media;
use App\Models\Package;
use App\Models\PackageGroup;
use App\Models\PackageSchedule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\WebpEncoder;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PackageRepository
{
    public function __construct(protected Package $model) {}

    public function createPackage(array $data): Package
    {
        return DB::transaction(function () use ($data) {
            return $this->model->create($data);
        });
    }

    public function createManyPackage(array $data): Collection
    {
        return collect($data)->map(fn (array $item) => $this->createPackage($item));
    }

    public function updatePackage(int $id, array $data): Package
    {
        return DB::transaction(function () use ($id, $data) {
            $package = $this->model->findOrFail($id);
            $package->update($data);

            return $package;
        });
    }

    public function createPackageSchedule(int $packageId, array $data): PackageSchedule
    {
        return DB::transaction(function () use ($packageId, $data) {
            return PackageSchedule::create(array_merge($data, ['package_id' => $packageId]));
        });
    }

    public function updatePackageSchedule(int $packageId, int $scheduleId, array $data): PackageSchedule
    {
        return DB::transaction(function () use ($packageId, $scheduleId, $data) {
            $schedule = PackageSchedule::where('package_id', $packageId)->findOrFail($scheduleId);
            $schedule->update($data);

            return $schedule;
        });
    }

    public function deletePackageSchedule(int $packageId, int $scheduleId): bool
    {
        return DB::transaction(function () use ($packageId, $scheduleId) {
            $schedule = PackageSchedule::where('package_id', $packageId)->findOrFail($scheduleId);

            return $schedule->delete();
        });
    }

    public function deletePackage(int $id): bool
    {
        return DB::transaction(function () use ($id) {

            $package = $this->model->findOrFail($id);
            $package->images()->delete();
            Storage::disk('public')->deleteDirectory(
                "upload/package/{$package->id}"
            );

            return $package->delete();
        });
    }

    // GET FEATURED INBOUND PACKAGES: get every package included in groups that display in inbound, distinct to avoid duplication
    public function getFeaturedInboundPackages(): array
    {
        $groups = PackageGroup::where('include_as_inbound', true)
            ->where('is_featured', true)
            ->with('packages.primaryImage')
            ->get();

        $packages = $groups->pluck('packages')->flatten()->unique('id');

        return [
            'packages' => $packages,
        ];
    }

    // GET FEATURED OUTBOUND PACKAGES: get every package included in groups that display in outbound, distinct to avoid duplication
    public function getFeaturedOutboundPackages(): array
    {
        $groups = PackageGroup::where('include_as_outbound', true)
            ->where('is_featured', true)
            ->with('packages.primaryImage')
            ->get();

        $packages = $groups->pluck('packages')->flatten()->unique('id');

        return [
            'packages' => $packages,
        ];
    }

    public function getPackageDetails(int $id): Package
    {
        return $this->model->with('schedules', 'packageGroups', 'primaryImage', 'images')->findOrFail($id);
    }

    public function getPackages(): Collection
    {
        return $this->model->with('primaryImage', 'schedules', 'packageGroups')->OrderBy('created_at', 'desc')->get();
    }

    public function storePackageImage(int $id, array $data)
    {
        $package = Package::findOrFail($id);

        $file = $data['image'];

        $manager = new ImageManager(new Driver());

        $image = $manager->decode($file->getPathname());

        // Resize while preserving aspect ratio
        $image->scaleDown(width: 2000);

        // Encode as WebP
        $encodedImage = $image->encode(
            new WebpEncoder(quality: 80)
        );
        
        // Generate unique filename
        $filename = Str::uuid() . '.webp';

        // Storage path
        $path = "upload/package/{$id}/{$filename}";

        // Store image
        Storage::disk('public')->put($path, (string) $encodedImage);

        // Get next order number
        $nextOrderNumber = Media::where('mediable_type', $package->getMorphClass())
            ->where('mediable_id', $id)
            ->max('order_number') + 1;

        return Media::create([
            'mediable_id' => $id,
            'mediable_type' => $package->getMorphClass(),
            'file_name' => $filename,
            'file_path' => $path,
            'alt_text' => pathinfo(
                $file->getClientOriginalName(),
                PATHINFO_FILENAME
            ),
            'url' => Storage::disk('public')->url($path),
            'disk' => 'public',
            'type' => 'image',
            'mime_type' => 'image/webp',
            'size' => strlen((string) $encodedImage),
            'order_number' => $nextOrderNumber,
            'is_primary' => false,
        ]);
    }

    public function deletePackageImages(int $id, array $mediaIds): void
    {
        $mediableType = (new Package)->getMorphClass();

        DB::transaction(function () use ($id, $mediaIds, $mediableType) {
            $mediaToDelete = Media::where('mediable_type', $mediableType)
                ->where('mediable_id', $id)
                ->whereIn('id', $mediaIds)
                ->get();

            foreach ($mediaToDelete as $file) {
                if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
                    Storage::disk('public')->delete($file->file_path);
                }
            }

            Media::where('mediable_type', $mediableType)
                ->where('mediable_id', $id)
                ->whereIn('id', $mediaIds)
                ->delete();
        });
    }

    public function updatePackageImageMeta(int $id, array $meta): void
    {
        $mediableType = (new Package)->getMorphClass();

        DB::transaction(function () use ($id, $meta, $mediableType) {
            foreach ($meta as $item) {
                Media::where('mediable_type', $mediableType)
                    ->where('mediable_id', $id)
                    ->where('id', $item['id'])
                    ->update([
                        'is_primary' => $item['is_primary'],
                        'order_number' => $item['order'],
                    ]);
            }
        });
    }

    public function getPackagesStatisticData()
    {
        return Package::getDashboardMetrics();
    }

    public function getDistinctCountries(): Collection
    {
        return \App\Models\Destination::select('country')
            ->distinct()
            ->orderBy('country')
            ->pluck('country');
    }


    public function getPackageBySlug(string $slug)
    {
        return $this->model->with('schedules', 'packageGroups', 'primaryImage', 'images')->where('slug', $slug)->first();
    }
}
