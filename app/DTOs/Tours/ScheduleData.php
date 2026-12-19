<?php

declare(strict_types=1);

namespace App\DTOs\Tours;

class ScheduleData
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $departureDate,
        public readonly string $returnDate,
        public readonly float $price,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            id: isset($data['id']) ? (int) $data['id'] : null,
            departureDate: $data['departure_date'],
            returnDate: $data['return_date'],
            price: (float) $data['price'],
        );
    }

    /**
     * @param array<int, array<string, mixed>> $schedules
     * @return array<int, self>
     */
    public static function collect(array $schedules): array
    {
        return array_map(
            fn(array $schedule) => self::from($schedule),
            $schedules,
        );
    }

    public function toArray(): array
    {
        return [
            'departure_date' => $this->departureDate,
            'return_date' => $this->returnDate,
            'price' => $this->price,
        ];
    }
}
