<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('schedule_groups')]
#[Fillable([
    'tour_id',
    'name',
    'is_visible',
])]
class ScheduleGroup extends Model
{
    use SoftDeletes;
    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
