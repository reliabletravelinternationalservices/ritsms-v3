<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Tour;

use App\Enums\Tour\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tour\TourStatusUpdateRequest;
use App\Models\Tour;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ViewTourController extends Controller
{
    //

    public function index(Tour $tour)
    {
        $tour->load(['thumbnail', 'itinerary', 'hotel.images']);
        return Inertia::render('admin/tour/ViewTour', [
            'tour' => [
                ...$tour->only([
                    'id',
                    'code',
                    'name',
                    'description',
                    'category',
                    'tour_type',
                    'duration',
                    'itinerary_type',
                    'highlights',
                    'inclusions',
                    'exclusions',
                    'terms_and_conditions',
                    'booking_deadline',
                    'notes',
                    'created_at',
                    'updated_at',
                ]),
                'thumbnail' => $tour->thumbnail?->only([
                    'file_name',
                    'url',
                    'alt_text',
                ]),
                'galleryAsset' => $tour->images?->map(fn($image) => $image->only([
                    'id',
                    'name',
                    'url',
                    'mime_type',
                    'size',
                    'sort_order'
                ])) ?? null,
                'videoAsset' => $tour->video?->only([
                    'id',
                    'name',
                    'url',
                    'mime_type',
                    'size',
                    'sort_order'
                ]) ?? null,
                'itinerary' => $tour->itinerary ? [
                    ...$tour->itinerary
                        ->map(fn($day) => $day->only([
                            'id',
                            'day_no',
                            'title',
                            'activities',
                        ]))
                        ->values(),
                ] : null,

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

                'status' => Status::fromTour(
                    $tour->state,
                    $tour->visibility
                )->value,
            ],
        ]);
    }

    public function statusUpdate(TourStatusUpdateRequest $request, Tour $tour)
    {
        $status = Status::from($request->validated('status'));

        $tour->update([
            'state' => $status->state(),
            'visibility' => $status->visibility(),
        ]);

        return redirect()->back();
    }
}
