<?php

namespace App\Http\Resources\Package;

use App\Http\Resources\Image\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupPackageResource extends JsonResource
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
            'title' => $this->title,
            'tag' => $this->tag,
            'description' => $this->description,
            'include_as_outbound' => (bool) $this->include_as_outbound,
            'include_as_inbound'  => (bool) $this->include_as_inbound,
            'is_featured' => (bool) $this->is_featured,
            'slug' => $this->slug,

            'image' => ImageResource::make($this->whenLoaded('image')),
            'packages' => PackageResource::collection($this->whenLoaded('packages')),
        ];
    }
}
