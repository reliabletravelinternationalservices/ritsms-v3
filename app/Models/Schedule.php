<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('schedules')]
#[Fillable([
    'tour_id',
    'price',
    'discount_price',
    'departure_date',
    'return_date',
    'min_pax',
    'max_pax',
])]
class Schedule extends Model
{
    use SoftDeletes;

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
