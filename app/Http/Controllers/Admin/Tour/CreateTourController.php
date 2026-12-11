<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourOverviewRequest;
use App\Http\Requests\Tour\TourRequest;
use App\Models\Tour;
use App\Services\Tour\TourService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CreateTourController extends Controller
{

    public function index(): Response
    {
        return Inertia::render('admin/tour/CreateTour');
    }

    public function store(TourRequest $request, TourService $tourService): RedirectResponse
    {
        $tourService->createTour($request->validated());
        return redirect()->back();
    }
}
