<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin\Tour\V1;

use App\Enums\Api\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourRequest;
use App\Http\Resources\V1\Tour\TourResource;
use App\Models\Tour;
use App\Services\Tour\TourService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function __construct(
        protected TourService $service
    ) {}

    public function store(Request $request): JsonResponse|TourResource
    {
        dd($request->all());
        $tour = $this->service->createTour($request->validated());

        if (!$tour) {
            return response()->json(Status::ERROR->withMessage('Failed to create tour.'), 500);
        }

        return TourResource::make($tour)->additional(Status::SUCCESS->withMessage('Tour created successfully.'));
    }



    public function update(TourRequest $request, Tour $tour): JsonResponse|TourResource
    {
        $tour = $this->service->updateTour($tour, $request->validated());

        if (!$tour) {
            return response()->json(Status::ERROR->withMessage('Failed to update tour.'), 500);
        }

        return TourResource::make($tour)->additional(Status::SUCCESS->withMessage('Tour updated successfully.'));
    }
}
