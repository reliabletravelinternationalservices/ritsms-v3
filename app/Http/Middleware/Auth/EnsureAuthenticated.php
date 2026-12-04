<?php

namespace App\Http\Middleware\Auth;

use App\Enums\User\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isClientDomain() && !$this->isAuthenticated(Role::CLIENT)) {
            return to_route('client.auth.login.index');
        }

        if ($this->isAdminDomain() && !$this->isAuthenticated(Role::ADMIN)) {
            return to_route('admin.auth.login.index');
        }

        return $next($request);
    }

    private function isAuthenticated(Role $role): bool
    {
        return auth()->guard('web')->check() && auth()->guard('web')->user()->role === $role;
    }

    private function isAdminDomain(): bool
    {
        return request()->getHost() === config('domain.admin');
    }

    private function isClientDomain(): bool
    {
        return request()->getHost() === config('domain.public');
    }
}
