<?php

declare(strict_types=1);

namespace App\Enums\Storage;

enum Collection: string
{
    case THUMBNAIL = 'thumbnail';

    /**
     * Required image width in pixels.
     */
    public function width(): ?int
    {
        return match ($this) {
            self::THUMBNAIL => 1200,
        };
    }

    /**
     * Required image height in pixels.
     */
    public function height(): ?int
    {
        return match ($this) {
            self::THUMBNAIL => 675,
        };
    }

    /**
     * Get required image dimensions.
     */
    public function dimensions(): ?array
    {
        if (! $this->requiresDimensions()) {
            return null;
        }

        return [
            'width' => $this->width(),
            'height' => $this->height(),
        ];
    }

    /**
     * Determine whether this collection requires image dimensions.
     */
    public function requiresDimensions(): bool
    {
        return $this->width() !== null && $this->height() !== null;
    }
}
