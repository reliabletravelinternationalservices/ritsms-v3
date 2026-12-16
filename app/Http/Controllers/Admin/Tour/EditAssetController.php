<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourAssetRequest;
use App\Models\Tour;
use App\Services\Tour\AssetService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditAssetController extends Controller
{
    public function index(Tour $tour)
    {
        $tour->load(['images', 'video']);

        return Inertia::render('admin/tour/EditAsset', [
            'tour' => [
                'id' => $tour->id,
                'name' => $tour->name,
            ],
            'galleryAsset' => $tour->images?->map(fn($image) => $image->only([
                'id',
                'name',
                'url',
                'mime_type',
                'size',
                'sort_order'
            ])),
            'videoAsset' => $tour->video?->only([
                'id',
                'name',
                'url',
                'mime_type',
                'size',
                'sort_order'
            ]),
        ]);
    }

    public function update(Tour $tour, Request $request, AssetService $service)
    {
        dd($request->all());
        $service->update($tour, $request->validated());
        return redirect()->back();
    }
}
