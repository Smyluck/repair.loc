<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        $users = User::all();
        $title = 'Авторизация';

        return view('auth.login', compact('users', 'title'));
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['email' => 'Неверные данные'])->withInput();
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/login');
    }
}
