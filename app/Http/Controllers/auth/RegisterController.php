<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterController extends \App\Http\Controllers\Controller
{
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'display_name'  => $request->name,
            'email'         => $request->email,
            'password_hash' => Hash::make($request->password),
            'is_active'     => true,
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Аккаунт создан!');
    }
}
