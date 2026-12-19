<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourScheduleRequest;
use App\Models\Tour;
use App\Services\Tour\ScheduleService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditScheduleController extends Controller
{
    public function index(Tour $tour)
    {
        $tour->load('schedules');

        return Inertia::render('admin/tour/EditSchedule', [
            'tour' => $tour->only([
                'id',
                'name',
                'duration',
            ]),

            'schedules' => $tour->schedules->map(fn($schedule) => [
                'id' => $schedule->id,
                'departure_date' => $schedule->departure_date->format('Y-m-d'),
                'return_date' => $schedule->return_date->format('Y-m-d'),
                'price' => $schedule->price,
            ])->values(),
        ]);
    }


    public function update(Tour $tour, TourScheduleRequest $request,  ScheduleService $service)
    {
        $service->update($tour, $request->validated());
        return redirect()->back();
    }
}
