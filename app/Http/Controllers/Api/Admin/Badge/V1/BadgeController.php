<?php

namespace App\Http\Controllers\Api\Admin\Badge\V1;

use App\Enums\Api\Status;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\Badge\BadgeResource;
use App\Services\Badge\BadgeService;
use Illuminate\Http\Request;

class BadgeController extends Controller
{
    public function searchBadges(Request $request, BadgeService $service)
    {
        $validated = $request->validate([
            'search' => ['required', 'string', 'min:1', 'max:120'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $badges = $service->searchBadges($validated);

        return BadgeResource::collection($badges)
            ->additional(Status::SUCCESS->withMessage('Badges fetched successfully.'));
    }
}
