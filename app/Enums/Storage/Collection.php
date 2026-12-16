<?php

declare(strict_types=1);

namespace App\Enums\Storage;

enum Collection: string
{
    case THUMBNAIL = 'thumbnail';
    case GALLERY = 'gallery';
    case VIDEO = 'video';

    /**
     * Required image width in pixels.
     */
    public function width(): ?int
    {
        return match ($this) {
            self::THUMBNAIL => 1200,
            self::GALLERY => 1200,
            self::VIDEO => null,
        };
    }

    /**
     * Required image height in pixels.
     */
    public function height(): ?int
    {
        return match ($this) {
            self::THUMBNAIL => 675,
            self::GALLERY => 900,
            self::VIDEO => null,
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

    /**
     * Determine whether this collection stores images.
     */
    public function isImage(): bool
    {
        return match ($this) {
            self::THUMBNAIL, self::GALLERY => true,
            self::VIDEO => false,
        };
    }

    /**
     * Determine whether this collection stores videos.
     */
    public function isVideo(): bool
    {
        return $this === self::VIDEO;
    }
}
