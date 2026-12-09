<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\DestinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Table('destinations')]
#[Fillable([
    'name',
    'slug',
    'parent_id',
])]
class Destination extends Model
{
    use SoftDeletes;

    public function parent(): BelongsTo
    {
        return $this->belongsTo(
            Destination::class,
            'parent_id'
        );
    }

    public function children(): HasMany
    {
        return $this->hasMany(
            Destination::class,
            'parent_id'
        );
    }

    public function tours(): BelongsToMany
    {
        return $this->belongsToMany(
            Tour::class,
            'tour_destinations'
        )->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }
}
