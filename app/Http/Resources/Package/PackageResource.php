<?php

namespace App\Http\Resources\Package;

use App\Http\Resources\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'base_price' => (float) $this->base_price,
            'duration' => (int) $this->duration,
            'destination' => $this->destination,
            'tag' => $this->tag,
            'slug' => $this->slug,

            'primary_image' => ImageResource::make($this->whenLoaded('primaryImage')),
        ];
    }
}
