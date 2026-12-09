<?php

namespace App\Services\Destination;

use App\DTOs\Filters\FilterData;
use App\Models\Destination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class DestinationService
{


    public function searchDestinations(array $param)
    {
        try {
            $filters = FilterData::from($param);

            $search = trim($filters->search ?? '');

            return Destination::query()
                ->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereIn('id', function ($subquery) use ($search) {
                            $subquery
                                ->select('descendants.id')
                                ->from('destinations as ancestors')
                                ->join('destinations as descendants', function ($join) {
                                    $join->on('descendants.parent_id', '=', 'ancestors.id');
                                })
                                ->where('ancestors.name', 'like', "%{$search}%");
                        });
                })
                ->orderBy('name')
                ->cursorPaginate($filters->per_page ?? 15)
                ->withQueryString();
        } catch (Throwable $e) {
            Log::error('Failed to search destinations.', [
                'params' => $param,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            throw $e;
        }
    }
}
