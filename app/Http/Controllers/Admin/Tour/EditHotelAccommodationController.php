<?php

namespace App\Http\Controllers\Admin\Tour;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourHotelAccommodationRequest;
use App\Models\Tour;
use App\Services\Tour\HotelService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EditHotelAccommodationController extends Controller
{
    public function index(Tour $tour)
    {
        $tour->load('hotel.images');

        return Inertia::render('admin/tour/EditHotelAccommodation', [
            'tour' => $tour->only([
                'id',
                'name',
            ]),

            'hotel' => $tour->hotel ? [
                'body' => $tour->hotel->body,

                'gallery' => $tour->hotel->images->map(fn($image) => $image->only([
                    'id',
                    'name',
                    'url',
                    'mime_type',
                    'size',
                    'sort_order',
                ]))->values(),
            ] : null,
        ]);
    }

    public function update(Tour $tour, TourHotelAccommodationRequest $request, HotelService $service)
    {
        $service->update($tour, $request->all());
        return redirect()->back();
    }
}
