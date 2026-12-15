<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourItineraryRequest;
use App\Models\Tour;
use App\Services\Tour\ItineraryService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditItineraryController extends Controller
{
    public function index(Tour $tour)
    {
        $tour->load(['itinerary']);
        return Inertia::render('admin/tour/EditItinerary', [
            'tourId' => $tour->id,
            'tourName' => $tour->name,
            'itinerary' => [
                ...$tour->itinerary
                    ->map(fn($day) => $day->only([
                        'id',
                        'day_no',
                        'title',
                        'activities',
                    ]))
                    ->values(),
            ]
        ]);
    }

    public function update(Tour $tour, TourItineraryRequest $request, ItineraryService $service)
    {
        $service->update($tour, $request->validated()['itinerary']);
        return redirect()->back();
    }
}
