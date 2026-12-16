<?php

declare(strict_types=1);

namespace App\Services\Media;

use App\Enums\Storage\Collection;
use App\Enums\Storage\Directory;
use App\Enums\Storage\Disk;
use App\Models\Media;
use App\Services\Storage\FileService;
use App\Settings\FileSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use RuntimeException;

class MediaService
{
    public function __construct(
        private readonly FileService $fileService,
    ) {}


    // STORE MEDIA AND FILE
    public function store(
        Directory $directory,
        UploadedFile $file,
        Collection $collection,
        Model $model,
        Disk $disk = Disk::PUBLIC,
        ?string $name = null,
        ?string $altText = null,
    ): Media {

        $path = $this->fileService->store(
            file: $file,
            directory: $directory->withId($model->getKey()),
            collection: $collection,
            disk: $disk,
        );

        try {

            return DB::transaction(function () use (
                $model,
                $path,
                $file,
                $disk,
                $collection,
                $name,
                $altText,
            ) {
                return $model->morphMany(Media::class, 'mediable')->create([
                    'uuid' => Str::uuid(),

                    'name' => $name,
                    'file_name' => basename($path),
                    'original_name' => $file->getClientOriginalName(),

                    'mime_type' => FileSettings::IMAGE_MIME_TYPE,
                    'extension' => FileSettings::IMAGE_FORMAT,
                    'size' => Storage::disk($disk->value)->size($path),

                    'original_mime_type' => $file->getMimeType(),
                    'original_extension' => $file->getClientOriginalExtension(),
                    'original_size' => $file->getSize(),

                    'disk' => $disk->value,
                    'path' => $path,

                    'collection' => $collection->value,
                    'alt_text' => $altText,
                    'width' => $collection->width(),
                    'height' => $collection->height(),
                ]);
            });
        } catch (\Throwable $exception) {
            $this->fileService->delete($path, $disk);

            throw $exception;
        }
    }


    // UPDATE MEDIA AND FILE
    public function update(
        Directory $directory,
        UploadedFile $file,
        Collection $collection,
        Model $model,
        Disk $disk = Disk::PUBLIC,
        array $removedMediaIds = [],
        ?string $name = null,
        ?string $altText = null,
    ): Media {
        $path = $this->fileService->store(
            file: $file,
            directory: $directory->withId($model->getKey()),
            collection: $collection,
            disk: $disk,
        );

        try {
            return DB::transaction(function () use (
                $model,
                $path,
                $file,
                $disk,
                $collection,
                $removedMediaIds,
                $name,
                $altText,
            ) {
                if (! empty($removedMediaIds)) {
                    $media = $model->morphMany(Media::class, 'mediable')
                        ->whereIn('id', $removedMediaIds)
                        ->get();

                    foreach ($media as $item) {
                        $this->delete($item);
                    }
                }

                return $model->morphMany(Media::class, 'mediable')->create([
                    'uuid' => Str::uuid(),

                    'name' => $name,
                    'file_name' => basename($path),
                    'original_name' => $file->getClientOriginalName(),

                    'mime_type' => FileSettings::IMAGE_MIME_TYPE,
                    'extension' => FileSettings::IMAGE_FORMAT,
                    'size' => Storage::disk($disk->value)->size($path),

                    'original_mime_type' => $file->getMimeType(),
                    'original_extension' => $file->getClientOriginalExtension(),
                    'original_size' => $file->getSize(),

                    'disk' => $disk->value,
                    'path' => $path,

                    'collection' => $collection->value,
                    'alt_text' => $altText,
                    'width' => $collection->width(),
                    'height' => $collection->height(),
                ]);
            });
        } catch (\Throwable $exception) {
            $this->fileService->delete($path, $disk);

            throw $exception;
        }
    }


    // DELETE MEDIA AND FILE
    public function delete(Media $media): void
    {
        $disk = Disk::from($media->disk);
        $path = $media->path;

        DB::transaction(fn() => $media->delete());

        $this->fileService->delete($path, $disk);
    }
}
