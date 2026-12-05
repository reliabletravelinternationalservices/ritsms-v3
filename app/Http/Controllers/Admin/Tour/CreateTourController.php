<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourOverviewRequest;
use App\Models\Tour;
use App\Services\Tour\TourService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CreateTourController extends Controller
{
    public function __construct(protected TourService $service) {}


    public function index(): Response
    {
        return Inertia::render('admin/tour/CreateTour');
    }

    public function storeOverview(TourOverviewRequest $request): RedirectResponse
    {
        $tour = $this->service->createTourOverview($request->validated());
        return to_route('admin.tours.edit', ['slug' => $tour->slug])->with('success', 'Tour saved successfully.');
    }
}
