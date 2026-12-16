<?php

declare(strict_types=1);

namespace App\Services\Storage;

use App\Enums\Storage\Collection;
use App\Enums\Storage\Disk;
use App\Settings\FileSettings;
use App\Settings\MediaSettings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;
use RuntimeException;

class FileService
{
    /**
     * Store an uploaded file.
     */
    public function store(
        UploadedFile $file,
        string $directory,
        Collection $collection,
        Disk $disk,
    ): string {
        $filename = $this->generateFilename();

        $path = $this->generatePath(
            directory: $directory,
            collection: $collection,
            filename: $filename,
        );

        $image = $this->processImage($file, $collection);

        $encoded = $this->encodeImage($image);

        $this->storeFile($encoded, $path, $disk);

        return $path;
    }

    /**
     * Replace an existing file.
     *
     * Stores the new file first, then deletes the existing one.
     */
    public function update(
        ?UploadedFile $file,
        ?string $existingPath,
        string $directory,
        Collection $collection,
        Disk $disk,
        bool $removeExisting = false,
    ): ?string {
        // No new upload.
        if (!$file) {
            if ($removeExisting && $existingPath) {
                $this->delete($existingPath, $disk);

                return null;
            }

            return $existingPath;
        }

        // Store new file first.
        $newPath = $this->store(
            file: $file,
            directory: $directory,
            collection: $collection,
            disk: $disk,
        );

        // Delete previous file after successful upload.
        if ($existingPath && $existingPath !== $newPath) {
            $this->delete($existingPath, $disk);
        }

        return $newPath;
    }

    /**
     * Delete a stored file.
     */
    public function delete(
        string $path,
        Disk $disk,
    ): bool {
        $storage = Storage::disk($disk->value);

        if (!$storage->exists($path)) {
            return true;
        }

        if (!$storage->delete($path)) {
            throw new RuntimeException(
                "Unable to delete file: {$path}"
            );
        }

        return true;
    }

    /**
     * Check if a stored file exists.
     */
    public function exists(
        string $path,
        Disk $disk,
    ): bool {
        return Storage::disk($disk->value)->exists($path);
    }

    /**
     * Generate a unique filename.
     */
    private function generateFilename(): string
    {
        return Str::uuid() . '.' . FileSettings::imageExtension();
    }

    /**
     * Generate storage path.
     */
    private function generatePath(
        string $directory,
        Collection $collection,
        string $filename,
    ): string {
        return trim($directory, '/')
            . "/{$collection->value}/{$filename}";
    }

    /**
     * Process uploaded image.
     */
    private function processImage(
        UploadedFile $file,
        Collection $collection,
    ): ImageInterface {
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

    /**
     * Encode image to WebP.
     */
    private function encodeImage(ImageInterface $image)
    {
        return $image->encodeUsingFormat(
            Format::WEBP,
            quality: FileSettings::QUALITY,
        );
    }

    /**
     * Store encoded file.
     */
    private function storeFile(
        mixed $encoded,
        string $path,
        Disk $disk,
    ): void {
        $stored = Storage::disk($disk->value)->put(
            $path,
            (string) $encoded,
        );

        if (!$stored) {
            throw new RuntimeException(
                "Unable to store file: {$path}"
            );
        }
    }
}
