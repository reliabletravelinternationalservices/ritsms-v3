<?php

namespace App\Http\Middleware\Auth;

use App\Enums\User\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->isAuthenticated()) {
            return to_route('admin.auth.login.index');
        }
        return $next($request);
    }

    private function isAuthenticated(): bool
    {
        return auth()->guard('web')->check() && in_array(
            auth()->guard('web')->user()->role,
            [Role::ADMIN, Role::AGENT]
        );
    }
}
