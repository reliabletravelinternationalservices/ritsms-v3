<?php

declare(strict_types=1);

namespace App\Supports\Authorizations;

use App\Enums\User\Type;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class ManagementGates
{
    public static function register(): void
    {
        Gate::define('access-as-management', function (User $user): bool {
            return in_array($user->role, [
                Type::ADMIN,
                Type::AGENT,
            ], true);
        });
    }
}
