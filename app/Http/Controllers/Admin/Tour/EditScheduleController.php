<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditScheduleController extends Controller
{
    public function index(Tour $tour)
    {
        return Inertia::render('admin/tour/EditSchedule', [
            'tour' => $tour->only([
                'id',
                'name',
            ])
        ]);
    }
}
