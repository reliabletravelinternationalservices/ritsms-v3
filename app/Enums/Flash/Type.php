<?php

namespace App\Enums\Flash;

enum Type: string
{
    case LOGIN = 'login';
    case LOGOUT = 'logout';
    case REGISTER = 'register';



    public function withMessage(): array
    {
        return match ($this) {
            self::LOGIN => [
                'message' => 'Welcome back!',
                'type' => 'success',
            ],
            self::LOGOUT => [
                'message' => 'You have been logged out.',
                'type' => 'success',
            ],
            self::REGISTER => [
                'message' => 'Your account has been created.',
                'type' => 'success',
            ],
        };
    }
}
