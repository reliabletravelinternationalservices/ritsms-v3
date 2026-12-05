<?php

namespace App\DTOs\Tours;

class OverviewData
{
    public function __construct(
        public string $name,
        public ?string $badge,
        public ?string $description,
        public string $highlights,
        public string $inclusions,
        public ?string $exclusions,
        public string $terms_and_conditions,
        public string $category,
        public int $duration,
        public string $itinerary_type,
        public ?string $booking_deadline,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            name: $data['name'],
            badge: $data['badge'] ?? null,
            description: $data['description'] ?? null,
            highlights: $data['highlights'],
            inclusions: $data['inclusions'],
            exclusions: $data['exclusions'] ?? null,
            terms_and_conditions: $data['terms_and_conditions'],
            category: $data['category'],
            duration: (int) $data['duration'],
            itinerary_type: $data['itinerary_type'],
            booking_deadline: $data['booking_deadline'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'badge' => $this->badge,
            'description' => $this->description,
            'highlights' => $this->highlights,
            'inclusions' => $this->inclusions,
            'exclusions' => $this->exclusions,
            'terms_and_conditions' => $this->terms_and_conditions,
            'category' => $this->category,
            'duration' => $this->duration,
            'itinerary_type' => $this->itinerary_type,
            'booking_deadline' => $this->booking_deadline,
        ];
    }
}
