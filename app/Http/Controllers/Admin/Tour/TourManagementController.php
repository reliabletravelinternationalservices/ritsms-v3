<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourFilterRequest;
use App\Models\Country;
use App\Services\Tour\TourService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TourManagementController extends Controller
{
    public function index(
        TourFilterRequest $request,
        TourService $tourService
    ): Response {
        $filters = $request->validated();

        $tours = $tourService->getTours($filters);

        $tours->getCollection()->load('thumbnail');

        $tours->through(fn($tour) => [
            ...$tour->only([
                'id',
                'code',
                'name',
                'state',
                'visibility',
                'category',
                'duration',
            ]),

            'thumbnail' => $tour->thumbnail?->only([
                'file_name',
                'url',
                'alt_text',
            ]),
        ]);

        return Inertia::render('admin/tour/TourManagement', [
            'filters' => [
                'search' => $filters['search'] ?? '',
                'destination' => $filters['destination'] ?? '',
                'category' => $filters['category'] ?? '',
                'state' => $filters['state'] ?? '',
                'visibility' => $filters['visibility'] ?? '',
                'page' => $tours->currentPage(),
                'perPage' => $tours->perPage(),
            ],
            'stats' => $this->stats($tourService),
            'tours' => $tours,
        ]);
    }

    private function stats(TourService $tourService, bool $onlyArchive = false): array
    {
        if ($onlyArchive) {
            return [
                'archiveTotal' => $tourService->getTotalTourArchived()
            ];
        }

        return [
            'overallTotal' => $tourService->getTotalTourCount(),
            'publishedTotal' => $tourService->getTotalTourPublished(),
            'privateTotal' => $tourService->getTotalTourPrivate(),
            'draftTotal' => $tourService->getTotalTourDraft(),
        ];
    }
}
