<?php

namespace App\Http\Controllers;

use App\Rules\StrongPassword;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        app(AuditService::class)->log('profile_updated', '更新个人资料');

        return back()->with('success', '个人资料已更新');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'string', 'min:8', 'confirmed', new StrongPassword],
        ]);

        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => '当前密码不正确']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        app(AuditService::class)->log('password_changed', '修改密码');

        return back()->with('success', '密码已修改');
    }
}
