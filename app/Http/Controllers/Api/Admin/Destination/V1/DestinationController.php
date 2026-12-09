<?php

namespace App\Http\Controllers\Api\Admin\Destination\V1;

use App\Enums\Api\Status;
use App\Http\Controllers\Controller;
use App\Http\Resources\V1\Destination\DestinationResource;
use App\Services\Destination\DestinationService;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function __construct(
        protected DestinationService $service
    ) {}

    public function searchDestination(Request $request)
    {
        $validated = $request->validate([
            'search' => ['required', 'string', 'min:1', 'max:120'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $destinations = $this->service->searchDestinations($validated);

        return DestinationResource::collection($destinations)
            ->additional(Status::SUCCESS->withMessage('Destinations fetched successfully.'));
    }
}
