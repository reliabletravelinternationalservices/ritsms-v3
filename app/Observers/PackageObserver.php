<?php

namespace App\Observers;

use App\Models\Package;
use App\Services\Cache\CacheService;
use Illuminate\Support\Facades\Cache;

class PackageObserver
{
     public function __construct(
          private readonly CacheService $cache
     ) {}


     private function clearCache(): void
     {
          $this->cache->flushGroup('packages');
          $this->cache->flushGroup('group-packages');
     }

     /**
      * Handle the Package "created" event.
      */
     public function created(Package $package): void
     {
          $this->clearCache();
     }

     /**
      * Handle the Package "updated" event.
      */
     public function updated(Package $package): void
     {
          $this->clearCache();
     }

     /**
      * Handle the Package "deleted" event.
      */
     public function deleted(Package $package): void
     {
          $this->clearCache();
     }

     /**
      * Handle the Package "restored" event.
      */
     public function restored(Package $package): void
     {
          $this->clearCache();
     }

     /**
      * Handle the Package "force deleted" event.
      */
     public function forceDeleted(Package $package): void
     {
          $this->clearCache();
     }
}
