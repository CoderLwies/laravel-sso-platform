<?php

namespace App\Http\Controllers;

use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $user->update(['last_login_at' => now()]);

            app(AuditService::class)->login($user->id, $request);

            if ($request->session()->has('oauth_intent')) {
                return redirect($request->session()->pull('oauth_intent'));
            }

            return redirect()->intended('/admin');
        }

        app(AuditService::class)->loginFailed($request->email, $request);

        return back()->withErrors(['email' => '邮箱或密码不正确']);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        app(AuditService::class)->logout($user);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
