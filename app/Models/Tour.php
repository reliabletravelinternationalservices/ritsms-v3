<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Storage\Collection;
use App\Enums\Tour\Category;
use App\Enums\Tour\ItineraryType;
use App\Enums\Tour\State;
use App\Enums\Tour\TourType;
use App\Enums\Tour\Visibility;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $code
 * @property string $slug
 * @property string $name
 * @property string $description
 * @property State $state
 * @property Visibility $visibility
 * @property Category|null $category
 * @property ItineraryType|null $itinerary_type
 * @property TourType|null $tour_type
 * @property int|null $duration
 * @property array|null $highlights
 * @property array|null $inclusions
 * @property array|null $exclusions
 * @property array|null $terms_and_conditions
 * @property \Illuminate\Support\Carbon|null $booking_deadline
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */

#[Table('tours')]
#[Fillable([
    'code',
    'slug',
    'name',
    'description',
    'state',
    'visibility',
    'category',
    'itinerary_type',
    'tour_type',
    'duration',
    'highlights',
    'inclusions',
    'exclusions',
    'terms_and_conditions',
    'booking_deadline',
    'notes',
])]


class Tour extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'state' => State::class,
            'visibility' => Visibility::class,
            'category' => Category::class,
            'itinerary_type' => ItineraryType::class,
            'tour_type' => TourType::class,

            'duration' => 'integer',

            'highlights' => 'array',
            'inclusions' => 'array',
            'exclusions' => 'array',
            'terms_and_conditions' => 'array',

            'booking_deadline' => 'date',
        ];
    }

    // Relationships

    public function transportations(): BelongsToMany
    {
        return $this->belongsToMany(
            Transportation::class,
            'tours_transportations'
        );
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

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(
            TourGroup::class,
            'tour_group_items'
        )
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }


    // REFERENCE


    public function itinerary(): HasMany
    {
        return $this->hasMany(Itinerary::class)->orderBy('day_no');;
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function hotel(): HasOne
    {
        return $this->hasOne(Hotel::class);
    }


    // PIVOTS

    public function destinations(): BelongsToMany
    {
        return $this->belongsToMany(
            Destination::class,
            'tour_destinations'
        )->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }




    // MEDIA MORPH
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }

    public function thumbnail(): MorphOne
    {
        return $this->media()
            ->one()
            ->where('collection', Collection::THUMBNAIL->value);
    }

    public function images(): MorphMany
    {
        return $this->media()
            ->where('collection', Collection::GALLERY->value)
            ->orderBy('sort_order');
    }

    public function video(): MorphOne
    {
        return $this->media()
            ->one()
            ->where('collection', Collection::PROMOTIONAL_VIDEO->value);
    }


    // BADGE MORPH
    public function badges(): MorphToMany
    {
        return $this->morphToMany(Badge::class, 'badgeable')
            ->withTimestamps();
    }
}
