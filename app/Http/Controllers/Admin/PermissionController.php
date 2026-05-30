<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Laravel\Passport\Client;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::orderBy('subsystem')->orderBy('name')->paginate(30);
        $subsystems = Permission::whereNotNull('subsystem')
            ->distinct()
            ->pluck('subsystem')
            ->sort()
            ->values();
        return view('admin.permissions.index', compact('permissions', 'subsystems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'subsystem' => 'nullable|string|max:255',
        ]);

        Permission::create([
            'name' => $data['name'],
            'subsystem' => $data['subsystem'] ?? null,
            'guard_name' => 'web',
        ]);

        return redirect()->route('admin.permissions.index')->with('success', '权限点创建成功');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return redirect()->route('admin.permissions.index')->with('success', '权限点已删除');
    }

    // API: 获取所有已注册的子系统列表（供前端下拉选择）
    public function getSubsystems()
    {
        $clients = Client::whereNotNull('owner_id')->get()->pluck('name', 'id');
        $fromPermissions = Permission::whereNotNull('subsystem')->distinct()->pluck('subsystem');
        return response()->json([
            'clients' => $clients,
            'tags' => $fromPermissions,
        ]);
    }
}
