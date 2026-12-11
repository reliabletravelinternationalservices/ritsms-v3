<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourRequest;
use App\Http\Requests\Tour\TourRequestOld;
use App\Http\Resources\V1\Tour\TourResource;
use App\Models\Country;
use App\Models\Tour;
use App\Services\Storage\MediaService;
use App\Services\Tour\TourService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class EditTourController extends Controller
{
    public function __construct(
        protected MediaService $service,
    ) {}

    public function index(Tour $tour): Response
    {
        $tour->load('thumbnail');

        return Inertia::render('admin/tour/EditTour', [
            'tour' => [
                ...$tour->only([
                    'id',
                    'name',
                    'duration',
                    'description',
                    'category',
                    'itinerary_type',
                    'highlights',
                    'inclusions',
                    'exclusions',
                    'terms_and_conditions',
                    'booking_deadline',
                ]),

                'existing_thumbnail' => $tour->thumbnail?->url,
            ],
        ]);
    }

    public function update(TourRequest $request, Tour $tour, TourService $tourService): RedirectResponse
    {
        $tour = $tourService->updateTour($tour, $request->validated());
        $tour->load('thumbnail');

        return to_route('admin.tours.edit.index', [
            'tour' => [
                ...$tour->only([
                    'id',
                    'name',
                    'duration',
                    'description',
                    'category',
                    'itinerary_type',
                    'highlights',
                    'inclusions',
                    'exclusions',
                    'terms_and_conditions',
                    'booking_deadline',
                ]),

                'existing_thumbnail' => $tour->thumbnail?->url,
            ],
        ]);
    }
}
