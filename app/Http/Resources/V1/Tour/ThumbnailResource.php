<?php

declare(strict_types=1);

namespace App\Http\Resources\V1\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ThumbnailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'file_name' => $this->file_name,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'url' => $this->url,
            'alt_text' => $this->alt_text,
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}
