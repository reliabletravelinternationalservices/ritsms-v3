<?php

namespace App\Http\Controllers\Client\Home;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageGroup;
use App\Services\Client\LandingService;
use Inertia\Inertia;
use Illuminate\Support\Str;

class LandingPageController extends Controller
{
    public function __construct(protected LandingService $service) {}


    public function index()
    {
        return Inertia::render('client/home/LandingPage');
    }
}
