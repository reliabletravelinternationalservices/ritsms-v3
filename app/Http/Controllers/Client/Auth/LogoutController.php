<?php

namespace App\Http\Controllers\Client\Auth;

use App\Enums\Flash\Type;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('client.auth.login.index')->with('flash', Type::LOGOUT->withMessage());
    }
}
