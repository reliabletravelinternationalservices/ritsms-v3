<?php

declare(strict_types=1);

namespace App\Services\Storage;

use App\Enums\Storage\Collection;
use App\Enums\Storage\Disk;
use App\Settings\FileSettings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Symfony\Component\Process\Process;
use RuntimeException;

class FileService
{
    public function store(
        UploadedFile $file,
        string $directory,
        Collection $collection,
        Disk $disk,
    ): string {
        $path = $this->generatePath(
            directory: $directory,
            collection: $collection,
            filename: $this->generateFilename($collection),
        );

        $tempPath = null;

        try {
            if ($collection->isImage()) {
                $contents = $this->processImage($file, $collection);

                $this->storeContents($contents, $path, $disk);
            } elseif ($collection->isVideo()) {
                $tempPath = $this->processVideo($file);

                $this->storeStream($tempPath, $path, $disk);
            } else {
                throw new RuntimeException('Unsupported file collection.');
            }

            return $path;
        } finally {
            if ($tempPath && file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }



    public function delete(string $path, Disk $disk): bool
    {
        $storage = Storage::disk($disk->value);

        if (! $storage->exists($path)) {
            return true;
        }

        if (! $storage->delete($path)) {
            throw new RuntimeException("Unable to delete file: {$path}");
        }

        return true;
    }

    public function exists(string $path, Disk $disk): bool
    {
        return Storage::disk($disk->value)->exists($path);
    }

    // ---------------------------------------------------------
    // Processing
    // ---------------------------------------------------------

    private function processImage(
        UploadedFile $file,
        Collection $collection,
    ): string {
        $manager = ImageManager::usingDriver(Driver::class);

        $image = $manager->decodeSplFileInfo($file);

        $dimensions = $collection->dimensions();

        if ($dimensions !== null) {
            $image->coverDown(
                width: $dimensions['width'],
                height: $dimensions['height'],
            );
        }

        return (string) $image->encodeUsingFormat(
            Format::WEBP,
            quality: FileSettings::QUALITY,
        );
    }

    private function processVideo(UploadedFile $file): string
    {
        $tempPath = tempnam(sys_get_temp_dir(), 'video_') . '.mp4';

        try {
            $process = new Process([
                'ffmpeg',
                '-y',
                '-i',
                $file->getRealPath(),
                '-map',
                '0:v:0',
                '-map',
                '0:a?',
                '-c:v',
                'libx264',
                '-preset',
                'medium',
                '-crf',
                '23',
                '-pix_fmt',
                'yuv420p',
                '-c:a',
                'aac',
                '-b:a',
                '128k',
                '-movflags',
                '+faststart',
                $tempPath,
            ]);

            $process->setTimeout(3600);
            $process->mustRun();

            return $tempPath;
        } catch (\Throwable $e) {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            throw $e;
        }
    }

    // ---------------------------------------------------------
    // Storage
    // ---------------------------------------------------------

    private function storeContents(
        string $contents,
        string $path,
        Disk $disk,
    ): void {
        $stored = Storage::disk($disk->value)->put($path, $contents);

        if (! $stored) {
            throw new RuntimeException("Unable to store file: {$path}");
        }
    }

    private function storeStream(
        string $tempPath,
        string $path,
        Disk $disk,
    ): void {
        $stream = fopen($tempPath, 'rb');

        if ($stream === false) {
            throw new RuntimeException('Unable to read processed video.');
        }

        try {
            $stored = Storage::disk($disk->value)->put($path, $stream);
        } finally {
            fclose($stream);
        }

        if (! $stored) {
            throw new RuntimeException("Unable to store video: {$path}");
        }
    }

    // ---------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------

    private function generateFilename(Collection $collection): string
    {
        return Str::uuid() . '.' . $collection->extension();
    }

    private function generatePath(
        string $directory,
        Collection $collection,
        string $filename,
    ): string {
        return trim($directory, '/') . "/{$collection->value}/{$filename}";
    }
}
