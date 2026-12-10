<?php

namespace App\Services\Storage;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use App\Enums\Storage\Collection;
use App\Enums\Storage\Disk;
use App\Models\Media;
use App\Settings\MediaSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Format;
use Intervention\Image\Interfaces\ImageInterface;
use RuntimeException;

class MediaService
{

    public function store(
        UploadedFile $file,
        Model $model,
        Collection $collection,
        Disk $disk,
        ?string $name = null,
        ?string $altText = null,
    ): Media {
        $original = $this->getOriginalFileInformation($file);

        $filename = $this->generateFilename();

        $image = $this->processImage($file, $collection);

        $encoded = $this->encodeImage($image);

        $path = $this->generatePath(
            $model,
            $collection,
            $filename,
        );

        $this->storeFile($encoded, $path, $disk);

        try {
            return $this->createMediaRecord(
                model: $model,
                collection: $collection,
                disk: $disk,
                path: $path,
                filename: $filename,
                encoded: $encoded,
                image: $image,
                original: $original,
                name: $name,
                altText: $altText,
            );
        } catch (\Throwable $exception) {
            $this->deleteFile($path, $disk->value);

            throw $exception;
        }
    }

    public function update(
        ?UploadedFile $file,
        Model $model,
        Collection $collection,
        Disk $disk,
        bool $removeExisting = false,
        ?string $name = null,
        ?string $altText = null,
    ): ?Media {
        $existingMedia = $model->morphMany(Media::class, 'mediable')
            ->where('collection', $collection->value)
            ->get();

        // No new upload.
        if (!$file) {
            if ($removeExisting) {
                $this->deleteExistingMedia($existingMedia);

                return null;
            }

            return $existingMedia->first();
        }

        // Upload new media first.
        $newMedia = $this->store(
            file: $file,
            model: $model,
            collection: $collection,
            disk: $disk,
            name: $name,
            altText: $altText,
        );

        // Always delete previous media after successful upload.
        $this->deleteExistingMedia($existingMedia);

        return $newMedia;
    }



    private function deleteExistingMedia(EloquentCollection $mediaItems): void
    {
        foreach ($mediaItems as $media) {
            $deleted = $this->deleteFile($media->path, $media->disk);

            if (!$deleted && Storage::disk($media->disk)->exists($media->path)) {
                throw new RuntimeException(
                    "Unable to delete media file: {$media->path}"
                );
            }

            $media->delete();
        }
    }
    // ==========================================
    // ORIGINAL FILE INFORMATION
    // ==========================================

    private function getOriginalFileInformation(
        UploadedFile $file,
    ): array {
        return [
            'original_name' => $file->getClientOriginalName(),
            'original_mime_type' => $file->getMimeType(),
            'original_extension' => $file->getClientOriginalExtension(),
            'original_size' => $file->getSize(),
        ];
    }

    // ==========================================
    // FILENAME
    // ==========================================

    private function generateFilename(): string
    {
        return Str::uuid() . '.' . MediaSettings::FORMAT;
    }

    // ==========================================
    // IMAGE PROCESSING
    // ==========================================

    private function processImage(
        UploadedFile $file,
        Collection $collection,
    ) {
        $manager = ImageManager::usingDriver(Driver::class);

        $image = $manager->decodeSplFileInfo($file);

        $dimensions = $collection->dimensions();

        if ($dimensions !== null) {
            $image->coverDown(
                width: $dimensions['width'],
                height: $dimensions['height'],
            );
        }

        return $image;
    }

    // ==========================================
    // IMAGE ENCODING
    // ==========================================

    private function encodeImage(ImageInterface $image)
    {
        return $image->encodeUsingFormat(
            Format::WEBP,
            quality: MediaSettings::QUALITY,
        );
    }

    // ==========================================
    // STORAGE PATH
    // ==========================================

    private function generatePath(
        Model $model,
        Collection $collection,
        string $filename,
    ): string {
        $directory = "{$model->getTable()}/{$model->getKey()}/{$collection->value}";

        return "{$directory}/{$filename}";
    }

    // ==========================================
    // STORE FILE
    // ==========================================

    private function storeFile(
        $encoded,
        string $path,
        Disk $disk,
    ): void {
        $stored = Storage::disk($disk->value)->put(
            $path,
            (string) $encoded,
        );

        if (! $stored) {
            throw new \RuntimeException('Unable to store media file.');
        }
    }

    // ==========================================
    // DATABASE RECORD
    // ==========================================

    private function createMediaRecord(
        Model $model,
        Collection $collection,
        Disk $disk,
        string $path,
        string $filename,
        $encoded,
        $image,
        array $original,
        ?string $name,
        ?string $altText,
    ): Media {
        return $model->morphMany(Media::class, 'mediable')->create([
            'uuid' => Str::uuid(),

            // File information
            'name' => $name,
            'file_name' => $filename,
            'original_name' => $original['original_name'],

            'mime_type' => MediaSettings::MIME_TYPE,
            'extension' => MediaSettings::FORMAT,
            'size' => strlen((string) $encoded),

            // Original file information
            'original_mime_type' => $original['original_mime_type'],
            'original_extension' => $original['original_extension'],
            'original_size' => $original['original_size'],

            // Storage
            'disk' => $disk->value,
            'path' => $path,

            // Metadata
            'collection' => $collection->value,
            'alt_text' => $altText,
            'width' => $image->width(),
            'height' => $image->height(),
        ]);
    }

    // ==========================================
    // DELETE STORED FILE
    // ==========================================

    private function deleteFile(
        string $path,
        string $disk,
    ): bool {
        return Storage::disk($disk)->delete($path);
    }
}
