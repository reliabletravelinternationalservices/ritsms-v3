<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Table('tour_itineraries')]
#[Fillable([
    'title',
    'tour_id',
    'itinerary_id',
])]
#[WithoutTimestamps]
class TourItinerary extends Pivot {}
