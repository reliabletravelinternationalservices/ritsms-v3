<?php

declare(strict_types=1);

namespace App\Services\Media;

use App\Enums\Storage\Collection;
use App\Enums\Storage\Directory;
use App\Enums\Storage\Disk;
use App\Models\Media;
use App\Services\Storage\FileService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function __construct(
        private readonly FileService $fileService,
    ) {}

    /**
     * Store media and its physical file.
     */
    public function store(
        Directory $directory,
        UploadedFile $file,
        Collection $collection,
        Model $model,
        Disk $disk = Disk::PUBLIC,
        int $sort_order = 0,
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
            return DB::transaction(fn() => $this->createMedia(
                model: $model,
                file: $file,
                path: $path,
                collection: $collection,
                disk: $disk,
                name: $name,
                altText: $altText,
                sort_order: $sort_order,
            ));
        } catch (\Throwable $exception) {
            $this->fileService->delete($path, $disk);

            throw $exception;
        }
    }

    /**
     * Store new media and remove selected existing media.
     */
    public function update(
        Directory $directory,
        UploadedFile $file,
        Collection $collection,
        Model $model,
        Disk $disk = Disk::PUBLIC,
        array $removedMediaIds = [],
        int $sort_order = 0,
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
            [$media, $removedFiles] = DB::transaction(function () use (
                $model,
                $file,
                $path,
                $collection,
                $disk,
                $removedMediaIds,
                $name,
                $sort_order,
                $altText,
            ) {
                $removedFiles = [];

                if (! empty($removedMediaIds)) {
                    $removedMedia = $model->morphMany(Media::class, 'mediable')
                        ->whereIn('id', $removedMediaIds)
                        ->get();

                    foreach ($removedMedia as $item) {
                        $removedFiles[] = [
                            'path' => $item->path,
                            'disk' => Disk::from($item->disk),
                        ];

                        $item->delete();
                    }
                }

                $media = $this->createMedia(
                    model: $model,
                    file: $file,
                    path: $path,
                    collection: $collection,
                    disk: $disk,
                    name: $name,
                    altText: $altText,
                    sort_order: $sort_order,
                );

                return [$media, $removedFiles];
            });

            // Delete physical files only after DB commit.
            foreach ($removedFiles as $removedFile) {
                $this->fileService->delete(
                    path: $removedFile['path'],
                    disk: $removedFile['disk'],
                );
            }

            return $media;
        } catch (\Throwable $exception) {
            // Clean up the newly uploaded file if DB operation fails.
            if (! isset($media)) {
                $this->fileService->delete($path, $disk);
            }

            throw $exception;
        }
    }

    /**
     * Delete media and its physical file.
     */
    public function delete(Media $media): void
    {
        $path = $media->path;
        $disk = Disk::from($media->disk);

        DB::transaction(fn() => $media->delete());

        $this->fileService->delete($path, $disk);
    }

    /**
     * Create a media database record.
     */
    private function createMedia(
        Model $model,
        UploadedFile $file,
        string $path,
        Collection $collection,
        Disk $disk,
        int $sort_order = 0,
        ?string $name = null,
        ?string $altText = null,

    ): Media {
        return $model->morphMany(Media::class, 'mediable')->create([
            'uuid' => Str::uuid(),

            'name' => $name,
            'file_name' => basename($path),
            'original_name' => $file->getClientOriginalName(),

            'mime_type' => $collection->mimeType(),
            'extension' => $collection->extension(),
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
            'sort_order' => $sort_order,
        ]);
    }
}
