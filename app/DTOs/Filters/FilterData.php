<?php

declare(strict_types=1);

namespace App\DTOs\Filters;

class FilterData
{
    public function __construct(
        public ?string $search,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            search: $data['search'] ?? '',
        );
    }

    public function toArray(): array
    {
        return [
            'search' => $this->search,
        ];
    }
}
