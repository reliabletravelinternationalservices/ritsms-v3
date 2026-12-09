<?php

declare(strict_types=1);

namespace App\Services\Badge;

use App\DTOs\Filters\FilterData;
use App\Models\Badge;
use Illuminate\Support\Facades\Log;
use Throwable;

class BadgeService
{
    public function searchBadges(array $param)
    {
        try {
            $filters = FilterData::from($param);

            $search = trim($filters->search ?? '');

            return Badge::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($query) use ($search) {
                        $query->where('name', 'like', "%{$search}%")
                            ->orWhere('slug', 'like', "%{$search}%");
                    });
                })
                ->orderBy('name')
                ->cursorPaginate($filters->per_page ?? 15)
                ->withQueryString();
        } catch (Throwable $e) {
            Log::error('Failed to search badges.', [
                'params' => $param,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }
}
