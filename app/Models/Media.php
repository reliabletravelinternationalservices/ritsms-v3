<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

#[Table('media')]
#[Fillable([
    'uuid',
    'name',
    'file_name',
    'original_name',
    'mime_type',
    'extension',
    'size',
    // private files only
    'original_mime_type',
    'original_extension',
    'original_size',
    // ----
    'disk',
    'path',
    'collection',
    'alt_text',
    'width',
    'height',
    'duration_seconds',

    'sort_order',
])]

#[Appends([
    'url',
])]
class Media extends Model
{

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }




    // APPENDS
    protected function url(): Attribute
    {
        return Attribute::make(
            get: fn() => filled($this->path) && filled($this->disk)
                ? Storage::disk($this->disk)->url($this->path)
                : null,
        );
    }
}
