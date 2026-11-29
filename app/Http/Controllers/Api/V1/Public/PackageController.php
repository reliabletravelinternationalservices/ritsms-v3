<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Package\GetGroupedPackageRequest;
use App\Http\Requests\Api\Package\GetPackagesRequest;
use App\Http\Resources\Package\GroupPackageResource;
use App\Http\Resources\Package\PackageResource;
use Illuminate\Http\Request;
use App\Services\Api\V1\Packages\PackageService;
use App\Services\Cache\CacheService;
use Illuminate\Support\Arr;

class PackageController extends Controller
{
    public function __construct(
        private PackageService $repo,
        private readonly CacheService $cache,
    ) {}
    public function getPackages(GetPackagesRequest $request)
    {
        try {
            $filters = $request->validated();
            $cacheKey = 'api:packages:' . md5(json_encode($filters));

            $data = $this->cache->remember(
                group: 'packages',
                key: $cacheKey,
                ttl: now()->addHours(24),
                callback: fn() => $this->repo->fetchPackages($filters),
            );

            if ($data->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No packages found.',
                    'data' => [],
                ], 404);
            }

            return PackageResource::collection($data)->additional([
                'success' => true,
                'message' => 'Packages retrieved successfully.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    public function getGroupedPackage(GetGroupedPackageRequest $request)
    {

        try {
            $filters = $request->validated();
            $cacheKey = 'api:group-packages:' . md5(json_encode($filters));

            $data = $this->cache->remember(
                group: 'group-packages',
                key: $cacheKey,
                ttl: now()->addHours(24),
                callback: fn() => $this->repo->fetchGroupedPackages($request->all()),
            );

            if ($data->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No package groups found.',
                    'data' => [],
                ], 404);
            }

            return GroupPackageResource::collection($data)->additional([
                'success' => true,
                'message' => 'Package groups retrieved successfully.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
