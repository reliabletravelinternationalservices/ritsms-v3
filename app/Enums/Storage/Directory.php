<?php

declare(strict_types=1);

namespace App\Enums\Storage;

enum Directory: string
{
    case TOURS = 'tours';
    case HOTEL = 'hotels';
    case DESTINATIONS = 'destinations';

    public function withId(int|string $id): string
    {
        return "{$this->value}/{$id}";
    }
}
