<?php

declare(strict_types=1);

namespace App\Enums\Tour;

enum Status: string
{
    case DRAFT = 'draft';
    case PUBLIC = 'public';
    case PRIVATE = 'private';

    public function state(): State
    {
        return match ($this) {
            self::DRAFT => State::DRAFT,
            self::PUBLIC, self::PRIVATE => State::PUBLISHED,
        };
    }

    public function visibility(): Visibility
    {
        return match ($this) {
            self::PUBLIC => Visibility::PUBLIC,
            self::DRAFT, self::PRIVATE => Visibility::PRIVATE,
        };
    }

    public static function fromTour(
        State $state,
        Visibility $visibility
    ): self {
        if ($state !== State::PUBLISHED) {
            return self::DRAFT;
        }

        return match ($visibility) {
            Visibility::PUBLIC => self::PUBLIC,
            Visibility::PRIVATE => self::PRIVATE,
        };
    }
}
