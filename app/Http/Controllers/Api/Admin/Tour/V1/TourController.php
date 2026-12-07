<?php

namespace App\Http\Controllers\Api\Admin\Tour\V1;

use App\Enums\Api\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\CreateTourRequest;
use App\Http\Resources\V1\Tour\TourResource;
use App\Services\Tour\TourService;
use Illuminate\Http\JsonResponse;

class TourController extends Controller
{
    public function __construct(
        protected TourService $service
    ) {}

    public function storeOverview(CreateTourRequest $request): JsonResponse|TourResource
    {
        $tour = $this->service->createTourOverview($request->validated()['overview']);

        if (!$tour) {
            return response()->json(Status::ERROR->withMessage('Failed to create tour overview.'), 500);
        }

        return TourResource::make($tour)->additional(Status::SUCCESS->withMessage('Tour overview created successfully.'));
    }
}
