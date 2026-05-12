<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['nullable', 'email'],
            'auth_user' => ['nullable', 'email'],
            'password' => ['nullable', 'string'],
            'auth_pass' => ['nullable', 'string'],
        ]);

        $email = (string) $request->input('email', $request->input('auth_user', ''));
        $password = (string) $request->input('password', $request->input('auth_pass', ''));

        $credentials = [
            'email' => $email,
            'password' => $password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('menu.index'));
        }

        return back()
            ->withInput(['email' => $email])
            ->with('error', 'Неверный email или пароль');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        if (User::where('email', $request->email)->exists()) {
            return back()->with('error', 'Email уже существует');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('user');

        return redirect('/login')->with('success', 'Регистрация успешна');
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}