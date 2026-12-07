<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('itineraries')]
#[Fillable([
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


    public function tours(): BelongsToMany
    {
        return $this->belongsToMany(Tour::class, 'tour_itineraries')
            ->using(TourItinerary::class)
            ->withPivot(['title']);
    }
}
