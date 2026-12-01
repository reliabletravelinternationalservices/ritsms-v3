<?php

namespace App\Http\Controllers\Client\About;

use App\Http\Controllers\Controller;
use App\Services\Client\AboutUsPageService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AboutUsController extends Controller
{
    public function __construct(protected AboutUsPageService $service){}
    public function index()
    {
        $this->service->initializeRootPageSEO();

        $clientImages = [
            '2009_2025' => collect(range(1, 15))
                    ->map(fn ($index) => [
                        'id' => $index,
                        'alt' => 'Reliable International Client Travel Pictures',
                        'src' => asset("storage/assets/clients/09-25/client_{$index}.webp"),
                    ])
                    ->values()
        ];

        return Inertia::render('client/about/AboutUsPage',  compact('clientImages'));
    }
}
