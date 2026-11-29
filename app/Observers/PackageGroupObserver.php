<?php

namespace App\Observers;

use App\Models\PackageGroup;
use App\Services\Cache\CacheService;

class PackageGroupObserver
{

    public function __construct(private readonly CacheService $cache) {}
    private function clearCache(): void
    {
        $this->cache->flushGroup('group-packages');
    }


    /**
     * Handle the PackageGroup "created" event.
     */
    public function created(PackageGroup $packageGroup): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroup "updated" event.
     */
    public function updated(PackageGroup $packageGroup): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroup "deleted" event.
     */
    public function deleted(PackageGroup $packageGroup): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroup "restored" event.
     */
    public function restored(PackageGroup $packageGroup): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroup "force deleted" event.
     */
    public function forceDeleted(PackageGroup $packageGroup): void
    {
        $this->clearCache();
    }
}
