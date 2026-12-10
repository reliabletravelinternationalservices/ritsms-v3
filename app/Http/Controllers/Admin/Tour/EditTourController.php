<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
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

    public function update(TourRequestOld $request, Tour $tour): RedirectResponse
    {

        DB::transaction(function () use (
            $request,
            $tour
        ) {
            $validatedData = $request->validated();
            $this->tourService->update($tour, $validatedData['overview']);

            if (array_key_exists('itineraries', $validatedData)) {
                $this->tourService->updateItineraries($tour, $validatedData['itineraries']);
            }

            if (array_key_exists('routes', $validatedData)) {
                $this->tourService->updateRoutes($tour, $validatedData['routes']);
            }

            if (array_key_exists('hotels', $validatedData)) {
                $this->tourService->updateHotels($tour, $validatedData['hotels']);
            }

            if (array_key_exists('schedules', $validatedData)) {
                $this->tourService->updateDepartures($tour, $validatedData['schedules']);
            }

            // Remove media
            if (! empty($validatedData['removed_media_ids'])) {
                $this->tourService->deleteMediaById($tour, $validatedData['removed_media_ids']);
            }

            if (! empty($validatedData['media_order'])) {
                $this->tourService->updateMediaOrder($tour, $validatedData['media_order']);
            }

            // New images
            if ($request->hasFile('images')) {
                $this->tourService->updateMultipleImages($tour, $request->file('images', []));
            }

            // New video
            if ($request->hasFile('video')) {
                $this->tourService->createVideo($tour, $request->file('video'));
            }
        });

        return to_route('admin.tours.edit', ['slug' => $tour->slug])
            ->setStatusCode(303)
            ->with('success', 'Tour saved successfully.');
    }

    public function updateStatus(Request $request, Tour $tour): RedirectResponse
    {
        $validatedData = $request->validate([
            'state' => 'required|string|in:draft,published,archived',
            'visibility' => 'required|string|in:public,private',
        ]);
        DB::transaction(function () use ($tour, $validatedData) {
            $this->tourService->updateStatus($tour, $validatedData);
        });

        return to_route('admin.tours.edit', ['slug' => $tour->slug])
            ->with('success', 'Tour status changed.');
    }
}
