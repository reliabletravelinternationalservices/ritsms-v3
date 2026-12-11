<?php

declare(strict_types=1);

namespace App\DTOs\Filters;

class FilterData
{
    public function __construct(
        public ?string $search = null,

        // Tour filters
        public ?string $destination = null,
        public ?string $category = null,
        public ?string $state = null,
        public ?string $visibility = null,

        // Pagination
        public ?int $page = null,
        public ?int $perPage = null,
    ) {}

    public static function from(array $data): self
    {
        return new self(
            search: isset($data['search'])
                ? (string) $data['search']
                : null,

            destination: isset($data['destination'])
                ? (string) $data['destination']
                : null,

            category: isset($data['category'])
                ? (string) $data['category']
                : null,

            state: isset($data['state'])
                ? (string) $data['state']
                : null,

            visibility: isset($data['visibility'])
                ? (string) $data['visibility']
                : null,

            page: isset($data['page'])
                ? (int) $data['page']
                : null,

            perPage: isset($data['perPage'])
                ? (int) $data['perPage']
                : null,
        );
    }
}
