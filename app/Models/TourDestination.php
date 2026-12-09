<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\WithoutTimestamps;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Table('tour_destinations')]
#[Fillable([
    'sort_order',
    'tour_id',
    'destination_id',
])]
#[WithoutTimestamps]
class TourDestination extends Pivot {}
