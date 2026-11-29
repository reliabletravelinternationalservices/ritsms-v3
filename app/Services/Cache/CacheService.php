<?php

namespace App\Services\Cache;

use Closure;
use DateInterval;
use DateTimeInterface;
use Illuminate\Cache\CacheManager;
use Illuminate\Contracts\Cache\Repository;

class CacheService
{
    public function __construct(
        private readonly CacheManager $cacheManager
    ) {}

    /**
     * Get the default cache repository.
     */
    private function store(): Repository
    {
        return $this->cacheManager->store();
    }

    /**
     * Check whether the current cache driver supports tags.
     */
    public function supportsTags(): bool
    {
        return $this->store()->supportsTags();
    }

    /**
     * Generate a structured cache key.
     */
    private function makeKey(string $group, string $key): string
    {
        $group = strtolower($group);

        // Redis/Memcached: tags handle group invalidation.
        if ($this->supportsTags()) {
            return "{$group}:{$key}";
        }

        // Other drivers: use a versioned namespace.
        $store = $this->store();
        $versionKey = "__cache_version:{$group}";

        $store->add($versionKey, 1);

        $version = $store->get($versionKey, 1);

        return "{$group}:v{$version}:{$key}";
    }

    /**
     * Get the appropriate cache repository.
     */
    private function repository(string $group)
    {
        $store = $this->store();

        return $store->supportsTags()
            ? $store->tags([$group])
            : $store;
    }

    /**
     * Retrieve an item from the cache.
     */
    public function get(
        string $group,
        string $key,
        mixed $default = null
    ): mixed {
        return $this->repository($group)->get(
            $this->makeKey($group, $key),
            $default
        );
    }

    /**
     * Store an item in the cache.
     */
    public function put(
        string $group,
        string $key,
        mixed $value,
        DateTimeInterface|DateInterval|int|null $ttl = null
    ): bool {
        return $this->repository($group)->put(
            $this->makeKey($group, $key),
            $value,
            $ttl
        );
    }

    /**
     * Store an item permanently.
     */
    public function forever(
        string $group,
        string $key,
        mixed $value
    ): bool {
        return $this->repository($group)->forever(
            $this->makeKey($group, $key),
            $value
        );
    }

    /**
     * Retrieve an item or execute the callback and cache its result.
     */
    public function remember(
        string $group,
        string $key,
        DateTimeInterface|DateInterval|int|null $ttl,
        Closure $callback
    ): mixed {
        return $this->repository($group)->remember(
            $this->makeKey($group, $key),
            $ttl,
            $callback
        );
    }

    /**
     * Retrieve an item or cache it permanently.
     */
    public function rememberForever(
        string $group,
        string $key,
        Closure $callback
    ): mixed {
        return $this->repository($group)->rememberForever(
            $this->makeKey($group, $key),
            $callback
        );
    }

    /**
     * Remove a specific cache item.
     */
    public function forget(string $group, string $key): bool
    {
        return $this->repository($group)->forget(
            $this->makeKey($group, $key)
        );
    }

    /**
     * Clear every cache item belonging to a group.
     */
    public function flushGroup(string $group): void
    {
        $store = $this->store();

        if ($store->supportsTags()) {
            $store->tags([$group])->flush();

            return;
        }

        // Invalidate the old namespace without flushing unrelated cache.
        $versionKey = "__cache_version:" . strtolower($group);

        $store->add($versionKey, 1);
        $store->increment($versionKey);
    }

    /**
     * Clear multiple cache groups.
     */
    public function flushGroups(array $groups): void
    {
        foreach ($groups as $group) {
            $this->flushGroup($group);
        }
    }
}
