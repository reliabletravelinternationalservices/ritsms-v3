<?php

declare(strict_types=1);

namespace App\Http\Resources\V1\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FormDataResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Basic Information
            'id' => $this->id,
            'name' => $this->name,

            // Classification
            'category' => $this->category?->value,
            'itinerary_type' => $this->itinerary_type?->value,
            'tour_type' => $this->tour_type?->value,

            // Details
            'duration' => $this->duration,
            'highlights' => $this->highlights,
            'inclusions' => $this->inclusions,
            'exclusions' => $this->exclusions,
            'description' => $this->description,
            'terms_and_conditions' => $this->terms_and_conditions,

            // Relationships
            'existing_thumbnail' => $this->whenLoaded(
                'thumbnail',
                fn() => $this->thumbnail?->url
            ),
        ];
    }
}
