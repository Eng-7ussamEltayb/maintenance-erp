<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // دالة عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('auth.login_pro');
    }

    // دالة معالجة بيانات تسجيل الدخول
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'engineer') {
                return redirect()->route('engineer.dashboard');
            }

            return redirect('/manager/dashboard');
        }

        return back()
            ->withErrors(['email' => 'بيانات الاعتماد غير صحيحة'])
            ->withInput($request->only('email', 'remember'));
    }

    // دالة تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}