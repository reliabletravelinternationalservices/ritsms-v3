<?php

namespace App\Enums\Storage;

enum Disk: string
{
    case PRIVATE = 'local';
    case PUBLIC = 'r2';

    public function disk(): string
    {
        return match ($this) {
            self::PRIVATE => 'local',
            self::PUBLIC => 'r2',
        };
    }
}
