<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\StrongPassword;
use App\Services\AuditService;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'min:8', new StrongPassword],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', '用户创建成功，请分配角色');
    }

    public function show(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $userRoles = $user->roles->pluck('id')->toArray();
        return view('admin.users.show', compact('user', 'roles', 'userRoles'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', '用户信息已更新');
    }

    public function updatePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed', new StrongPassword],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('admin.users.show', $user)
            ->with('success', '密码已重置');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['name' => '不能删除自己的账号']);
        }

        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', '用户已删除');
    }

    public function assignRoles(Request $request, User $user)
    {
        $data = $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $oldRoles = $user->roles->pluck('name')->toArray();
        $roles = Role::whereIn('id', $data['roles'] ?? [])->get();
        $user->syncRoles($roles);

        app(AuditService::class)->roleChange($user->id, $oldRoles, $roles->pluck('name')->toArray());

        return redirect()->route('admin.users.show', $user)->with('success', '角色分配成功');
    }
}
