<?php

declare(strict_types=1);

namespace App\Settings;

final class FileSettings
{
    /**
     * Default output image format.
     */
    public const IMAGE_FORMAT = 'webp';

    /**
     * Default output MIME type.
     */
    public const IMAGE_MIME_TYPE = 'image/webp';

    /**
     * WebP image quality (0 - 100).
     */
    public const QUALITY = 90;

    /**
     * Automatically orient images using EXIF data.
     */
    public const AUTO_ORIENT = true;

    /**
     * Strip unnecessary metadata from processed images.
     */
    public const STRIP_METADATA = true;

    /**
     * Maximum allowed upload size in kilobytes.
     */
    public const MAX_UPLOAD_SIZE = 10240;

    /**
     * Maximum promotional video duration in seconds.
     */
    public const MAX_VIDEO_DURATION = 60;

    /**
     * Maximum promotional video upload size in kilobytes.
     */
    public const MAX_VIDEO_UPLOAD_SIZE = 102400;

    /**
     * Get the generated file extension.
     */
    public static function imageExtension(): string
    {
        return self::IMAGE_FORMAT;
    }
}
