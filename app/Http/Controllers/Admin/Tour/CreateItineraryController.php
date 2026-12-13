<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CreateItineraryController extends Controller
{
    public function index()
    {
        return Inertia::render('admin/tour/CreateItinerary');
    }

    public function store()
    {
        return back();
    }
}
