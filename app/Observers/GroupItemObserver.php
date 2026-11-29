<?php

namespace App\Observers;

use App\Models\PackageGroupItem;
use App\Services\Cache\CacheService;

class GroupItemObserver
{

    public function __construct(private readonly CacheService $cache) {}
    private function clearCache(): void
    {
        $this->cache->flushGroup('group-packages');
    }

    /**
     * Handle the PackageGroupItem "created" event.
     */
    public function created(PackageGroupItem $packageGroupItem): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroupItem "updated" event.
     */
    public function updated(PackageGroupItem $packageGroupItem): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroupItem "deleted" event.
     */
    public function deleted(PackageGroupItem $packageGroupItem): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroupItem "restored" event.
     */
    public function restored(PackageGroupItem $packageGroupItem): void
    {
        $this->clearCache();
    }

    /**
     * Handle the PackageGroupItem "force deleted" event.
     */
    public function forceDeleted(PackageGroupItem $packageGroupItem): void
    {
        $this->clearCache();
    }
}
