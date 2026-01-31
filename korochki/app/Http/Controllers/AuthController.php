<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $credentials = $request->only('login', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'login' => 'Неверный логин или пароль.',
        ])->onlyInput('login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|string|min:6|regex:/^[a-zA-Z0-9]+$/|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'full_name' => 'required|string|regex:/^[А-Яа-яЁё\s]+$/u',
            'phone' => 'required|string|regex:/^8\(\d{2}\)\d{3}-\d{2}-\d{2}$/',
            'email' => 'required|email|unique:users',
        ], [
            'login.regex' => 'Логин должен содержать только латинские буквы и цифры.',
            'full_name.regex' => 'ФИО должно содержать только кириллические символы и пробелы.',
            'phone.regex' => 'Телефон должен быть в формате 8(XX)XXX-XX-XX.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Регистрация успешна!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
