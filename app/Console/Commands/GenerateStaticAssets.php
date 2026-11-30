<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateStaticAssets extends Command
{
 protected $signature = 'storage:generate
                            {--overwrite : Overwrite existing files}';

    protected $description = 'Copy files from private storage to public storage';

    public function handle(): int
    {
        $source = storage_path('app/private');
        $destination = storage_path('app/public');

        if (! File::isDirectory($source)) {
            $this->error("Source directory does not exist: {$source}");

            return self::FAILURE;
        }

        File::ensureDirectoryExists($destination);

        $files = File::allFiles($source);

        if (empty($files)) {
            $this->warn('No files found in private storage.');

            return self::SUCCESS;
        }

        $copied = 0;
        $skipped = 0;

        $this->withProgressBar($files, function ($file) use (
            $source,
            $destination,
            &$copied,
            &$skipped
        ) {
            $relativePath = $file->getRelativePathname();

            $target = $destination . DIRECTORY_SEPARATOR . $relativePath;

            // Skip existing files unless overwrite is enabled.
            if (File::exists($target) && ! $this->option('overwrite')) {
                $skipped++;

                return;
            }

            File::ensureDirectoryExists(dirname($target));

            File::copy($file->getPathname(), $target);

            $copied++;
        });

        $this->newLine(2);

        $this->info("Successfully copied: {$copied} files");
        $this->warn("Skipped: {$skipped} files");

        return self::SUCCESS;
    }
}
