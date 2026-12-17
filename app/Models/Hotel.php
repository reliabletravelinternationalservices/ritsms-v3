<?php

namespace App\Models;

use App\Enums\Storage\Collection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Override;

#[Table('hotels')]
#[Fillable([
    'tour_id',
    'body'
])]
class Hotel extends Model
{

    protected function casts(): array
    {
        return [
            'body' => 'array'
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }


    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function images(): MorphMany
    {
        return $this->media()
            ->where('collection', Collection::GALLERY->value)
            ->orderBy('sort_order');
    }
}
