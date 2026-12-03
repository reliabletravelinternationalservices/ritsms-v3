<?php

namespace App\Http\Controllers\Client\Auth;

use App\Enums\Flash\Type;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class LoginController extends Controller
{
    public function index()
    {
        return Inertia::render('client/auth/Login');
    }


    public function store(LoginRequest $request)
    {

        if (!Auth::guard('web')->attempt(
            $request->only('email', 'password'),
            $request->boolean('remember') ?? false
        )) {
            return back()->withErrors([
                'email' => 'The email or password is incorrect.',
            ]);
        }

        $request->session()->regenerate();

        return to_route('client.landing')->with('flash', Type::LOGIN->withMessage());
    }
}
