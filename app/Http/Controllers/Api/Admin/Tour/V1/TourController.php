<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin\Tour\V1;

use App\Enums\Api\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourRequest;
use App\Http\Resources\V1\Tour\FormDataResource;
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

    public function store(TourRequest $request): JsonResponse
    {
        $tour = $this->service->createTour($request->validated());

        if (!$tour) {
            return response()->json(Status::ERROR->withMessage('Failed to create tour.'), 500);
        }

        return  response()->json(Status::SUCCESS->withMessage('Tour created successfully.'), 200);
    }



    public function update(TourRequest $request, Tour $tour): JsonResponse|FormDataResource
    {
        $tour = $this->service->updateTour($tour, $request->validated());

        if (!$tour) {
            return response()->json(Status::ERROR->withMessage('Failed to update tour.'), 500);
        }
        return FormDataResource::make($tour)->additional(Status::SUCCESS->withMessage('Tour updated successfully.'));
    }
}
