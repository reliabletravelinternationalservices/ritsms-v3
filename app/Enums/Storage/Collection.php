<?php

declare(strict_types=1);

namespace App\Enums\Storage;

use App\Settings\FileSettings;

enum Collection: string
{
    case THUMBNAIL = 'thumbnail';
    case GALLERY = 'gallery';
    case PROMOTIONAL_VIDEO = 'promotional_video';

    public function extension(): string
    {
        return match ($this) {
            self::THUMBNAIL, self::GALLERY => 'webp',
            self::PROMOTIONAL_VIDEO => 'mp4',
        };
    }

    public function mimeType(): string
    {
        return match ($this) {
            self::THUMBNAIL, self::GALLERY => 'image/webp',
            self::PROMOTIONAL_VIDEO => 'video/mp4',
        };
    }


    public function width(): ?int
    {
        return match ($this) {
            self::THUMBNAIL, self::GALLERY  => 1200,
            self::PROMOTIONAL_VIDEO => null,
        };
    }

    public function height(): ?int
    {
        return match ($this) {
            self::THUMBNAIL => 675,
            self::GALLERY => 900,
            self::PROMOTIONAL_VIDEO => null,
        };
    }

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

    public function requiresDimensions(): bool
    {
        return $this->width() !== null && $this->height() !== null;
    }

    public function isImage(): bool
    {
        return match ($this) {
            self::THUMBNAIL, self::GALLERY  => true,
            self::PROMOTIONAL_VIDEO => false,
        };
    }

    public function isVideo(): bool
    {
        return $this === self::PROMOTIONAL_VIDEO;
    }
}
