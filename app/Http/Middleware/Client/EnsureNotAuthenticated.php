<?php

namespace App\Http\Middleware\Client;

use App\Enums\User\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->guard('web')->check() && auth()->guard('web')->user()->role === Role::CLIENT) {
            return redirect()->route('client.landing');
        }
        return $next($request);
    }
}
