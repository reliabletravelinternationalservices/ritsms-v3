<?php

namespace App\Enums\Api;

enum Status: string
{
    case SUCCESS = 'success';
    case ERROR = 'error';

    public function withMessage(?string $message): array
    {
        return match ($this) {
            self::SUCCESS => [
                'message' => $message ?? 'Operation completed successfully.',
                'type' => 'success',
            ],
            self::ERROR => [
                'message' => $message ?? 'An error occurred.',
                'type' => 'error',
            ],
        };
    }
}
