<?php

namespace App\Repository\Destination;

use App\Models\DestinationLocation;
use App\Models\Media;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;

class DestinationLocationRepository
{
    public function createDestinationLocation(array $destination)
    {
        return DB::transaction(function () use ($destination) {
            return DestinationLocation::create($destination);
        });
    }


    public function createManyDestinationLocation(array $destinations)
    {
        return collect($destinations)->map(fn(array $item) => $this->createDestinationLocation($item));
    }

    public function deleteLocation(int $locationID)
    {
        return DB::transaction(function () use ($locationID) {
            $location = DestinationLocation::findOrFail($locationID);
            return $location->delete();
        });
    }

    public function createLocation(array $data, int $destID)
    {
        $data['destination_id'] = $destID;
        return $this->createDestinationLocation($data);
    }

    public function updateLocation(int $locationID, array $data)
    {
        return DB::transaction(function () use ($locationID, $data) {
            $location = DestinationLocation::findOrFail($locationID);
            return $location->update($data);
        });
    }

    public function getLocationByID(int $locationID)
    {
        return DestinationLocation::with(['image', 'destination'])->findOrFail($locationID);
    }

    public function getDistinctLocationNames(): array
    {
        return DestinationLocation::query()
            ->select('name')
            ->distinct()
            ->orderBy('name')
            ->pluck('name')
            ->toArray();
    }


    public function getLocationsByCountryName(string $countryName)
    {
        return DestinationLocation::whereHas('destination', function ($query) use ($countryName) {
            $query->where('country', $countryName);
        })
            ->select('name')
            ->distinct()
            ->orderBy('name')
            ->pluck('name');
    }

    public function createLocationImage(DestinationLocation $location, object $image)
    {
        // Initialize image manager
        $manager = new ImageManager(new Driver());

        // Decode uploaded image
        $processedImage = $manager->decode($image->getPathname());

        // Resize while preserving aspect ratio
        $processedImage->scaleDown(width: 2000);

        // Encode as WebP
        $encodedImage = $processedImage->encode(
            new WebpEncoder(quality: 80)
        );

        // Generate unique filename
        $filename = Str::uuid() . '.webp';

        // Storage path
        $path = "upload/location/{$location->id}/{$filename}";

        return DB::transaction(function () use (
            $location,
            $image,
            $encodedImage,
            $filename,
            $path
        ) {
            Storage::disk('public')->put($path, (string) $encodedImage);

            return $location->image()->create([
                'file_name' => $filename,
                'file_path' => $path,
                'url' => Storage::disk('public')->url($path),
                'disk' => 'public',
                'mime_type' => 'image/webp',
                'size' => strlen((string) $encodedImage),
                'alt_text' => $location->name,
                'order_number' => 1,
                'is_primary' => true,
            ]);
        });
    }

    public function updateLocationImage(int $locationID, object $image)
    {
        $location = DestinationLocation::findOrFail($locationID);

        // Initialize image manager
        $manager = new ImageManager(new Driver());

        // Decode uploaded image
        $processedImage = $manager->decode($image->getPathname());

        // Resize while preserving aspect ratio
        $processedImage->scaleDown(width: 2000);

        // Encode as WebP
        $encodedImage = $processedImage->encode(
            new WebpEncoder(quality: 80)
        );

        // Generate unique filename
        $filename = Str::uuid() . '.webp';

        // Storage path
        $path = "upload/location/{$location->id}/{$filename}";

        return DB::transaction(function () use (
            $location,
            $image,
            $encodedImage,
            $filename,
            $path
        ) {
            $media = $location->image;

            // Store new image first
            Storage::disk('public')->put($path, (string) $encodedImage);

            $mediaData = [
                'file_name' => $filename,
                'file_path' => $path,
                'alt_text' => $location->name,
                'url' => Storage::disk('public')->url($path),
                'disk' => 'public',
                'type' => 'image',
                'mime_type' => 'image/webp',
                'size' => strlen((string) $encodedImage),
            ];

            if ($media) {
                $oldDisk = $media->disk ?: 'public';
                $oldPath = $media->file_path;

                $media->update($mediaData);

                // Delete old image after successful database update
                if ($oldPath !== $path) {
                    Storage::disk($oldDisk)->delete($oldPath);
                }

                return $media->refresh();
            }

            return $location->image()->create([
                ...$mediaData,
                'order_number' => 1,
                'is_primary' => true,
            ]);
        });
    }

    public function deleteLocationImage(int $id)
    {
        return DB::transaction(function () use ($id) {
            $media = Media::where('mediable_id', $id)
                ->where('mediable_type', DestinationLocation::class)
                ->first();

            if ($media) {
                Storage::disk($media->disk)->delete($media->file_path);
                return $media->delete();
            }

            return false;
        });
    }
}
