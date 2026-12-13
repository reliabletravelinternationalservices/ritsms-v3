<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('itineraries')]
#[Fillable([
    'tour_id',
    'day_no',
    'title',
    'activities',
])]

class Itinerary extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'day_no' => 'integer',
            'activities' => 'array',
        ];
    }


    public function tours(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
