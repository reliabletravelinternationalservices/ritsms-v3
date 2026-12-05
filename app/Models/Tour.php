<?php

namespace App\Models;

use App\Enums\Tour\Category;
use App\Enums\Tour\ItineraryType;
use App\Enums\Tour\State;
use App\Enums\Tour\TourType;
use App\Enums\Tour\Visibility;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Attributes\Table;


/**
 * @property Category $category
 * @property ItineraryType $itinerary_type
 * @property TourType $tour_type
 * @property State $state
 * @property Visibility $visibility
 * @property array $highlights
 * @property array $inclusions
 * @property array|null $exclusions
 * @property array $description
 * @property array $terms_and_conditions
 */

#[Table('tours')]
#[Fillable([
    'code',
    'slug',
    'name',
    'category',
    'itinerary_type',
    'tour_type',
    'state',
    'visibility',
    'duration',
    'highlights',
    'inclusions',
    'exclusions',
    'terms_and_conditions',
    'description',
    'badge',
    'booking_deadline',
    'notes'
])]

class Tour extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'category' => Category::class,
            'itinerary_type' => ItineraryType::class,
            'tour_type' => TourType::class,
            'state' => State::class,
            'visibility' => Visibility::class,

            'highlights' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',

            'description' => 'array',
            'terms_and_conditions' => 'array',
        ];
    }


    // Relationships
    public function transportations(): BelongsToMany
    {
        return $this->belongsToMany(Transportation::class, 'tours_transportations');
    }

    public function routes(): HasMany
    {
        return $this->hasMany(TourRoute::class)
            ->orderBy('sequence');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(TourDeparture::class);
    }



    public function itineraries(): HasMany
    {
        return $this->hasMany(TourItinerary::class)
            ->orderBy('day_no');
    }


    public function hotels(): HasMany
    {
        return $this->hasMany(TourHotel::class);
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable')
            ->orderBy('order_number');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(
            TourGroup::class,
            'tour_group_items'
        )->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }
}
