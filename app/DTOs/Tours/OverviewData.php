<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

use Illuminate\Http\UploadedFile;

class OverviewData
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly ?string $highlights,
        public readonly ?string $inclusions,
        public readonly ?string $exclusions,
        public readonly ?string $terms_and_conditions,
        public readonly ?string $category,
        public readonly ?int $duration,
        public readonly ?string $itinerary_type,
        public readonly ?string $booking_deadline,
        public readonly ?UploadedFile $thumbnail,
        public readonly ?bool $remove_thumbnail,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            highlights: $data['highlights'] ?? null,
            inclusions: $data['inclusions'] ?? null,
            exclusions: $data['exclusions'] ?? null,
            terms_and_conditions: $data['policies'] ?? null,
            category: $data['category'] ?? null,
            duration: $data['duration'] !== null
                ? (int) $data['duration']
                : null,
            itinerary_type: $data['itinerary_type'] ?? null,
            booking_deadline: $data['booking_deadline'] ?? null,
            thumbnail: $data['thumbnail'] ?? null,
            remove_thumbnail: isset($data['remove_thumbnail'])
                ? $data['remove_thumbnail'] === '1'
                : null,
        );
    }
    public function toArray(): array
    {
        return [
            'name' => $this->name,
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

    public function thumbnail(): ?UploadedFile
    {
        return $this->thumbnail;
    }
}
