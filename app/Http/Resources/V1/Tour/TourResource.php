<?php

declare(strict_types=1);

namespace App\Http\Resources\V1\Tour;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TourResource extends JsonResource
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
            'code' => $this->code,
            'slug' => $this->slug,
            'name' => $this->name,
            'notes' => $this->notes,

            // Classification
            'category' => $this->category?->value,
            'itinerary_type' => $this->itinerary_type?->value,
            'tour_type' => $this->tour_type?->value,
            'state' => $this->state?->value,
            'visibility' => $this->visibility?->value,

            // Details
            'duration' => $this->duration,
            'highlights' => $this->highlights,
            'inclusions' => $this->inclusions,
            'exclusions' => $this->exclusions,
            'description' => $this->description,
            'terms_and_conditions' => $this->terms_and_conditions,
            'booking_deadline' => $this->booking_deadline,
            'thumbnail' => $this->$this->thumbnail,

            // Relationships
            // 'transportations' => TransportationResource::collection(
            //     $this->whenLoaded('transportations')
            // ),

            // 'routes' => TourRouteResource::collection(
            //     $this->whenLoaded('routes')
            // ),

            // 'departures' => TourDepartureResource::collection(
            //     $this->whenLoaded('departures')
            // ),

            // 'itineraries' => TourItineraryResource::collection(
            //     $this->whenLoaded('itineraries')
            // ),

            // 'hotels' => TourHotelResource::collection(
            //     $this->whenLoaded('hotels')
            // ),

            // 'media' => MediaResource::collection(
            //     $this->whenLoaded('media')
            // ),

            // 'groups' => TourGroupResource::collection(
            //     $this->whenLoaded('groups')
            // ),

            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
