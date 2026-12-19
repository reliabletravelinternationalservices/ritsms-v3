<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Schedule\Status;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('schedules')]
#[Fillable([
    'tour_id',
    'schedule_group_id',
    'price',
    'departure_date',
    'return_date',
    'status',
])]
class Schedule extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'status' => Status::class,
            'price' => 'integer',
            'discount_price' => 'integer',
            'departure_date' => 'date',
            'return_date' => 'date',
        ];
    }
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ScheduleGroup::class);
    }
}
