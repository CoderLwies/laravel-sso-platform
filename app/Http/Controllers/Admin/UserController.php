<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $userRoles = $user->roles->pluck('id')->toArray();
        return view('admin.users.show', compact('user', 'roles', 'userRoles'));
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
