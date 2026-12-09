<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Badge extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'color',
        'text_color',
    ];

    public function tours(): MorphToMany
    {
        return $this->morphedByMany(Tour::class, 'badgeable')
            ->withTimestamps();
    }
}
