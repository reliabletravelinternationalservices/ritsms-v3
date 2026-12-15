<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

class ItineraryData
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $dayNo,
        public readonly string $title,
        public readonly ?string $activities,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (int) $data['id'] : null,
            dayNo: (int) $data['day_no'],
            title: $data['title'],
            activities: $data['activities'] ?? null,
        );
    }

    /**
     * @param array<int, array<string, mixed>> $itinerary
     * @return array<int, self>
     */
    public static function collect(array $itinerary): array
    {
        return array_map(
            fn(array $day) => self::from($day),
            $itinerary,
        );
    }

    public function toArray(): array
    {
        return [
            'day_no' => $this->dayNo,
            'title' => $this->title,
            'activities' => $this->activities,
        ];
    }
}
