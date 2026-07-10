<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubsystemRole;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Laravel\Passport\Client;
use Spatie\Permission\Models\Role;

class SubsystemRoleController extends Controller
{
    public function index()
    {
        $clients = Client::where('revoked', false)->orderBy('name')->get();
        $roles = Role::orderBy('name')->get();

        $mappings = [];
        foreach ($clients as $client) {
            $mappings[$client->id] = [
                'client' => $client,
                'roles' => SubsystemRole::where('subsystem', $client->id)
                    ->with('role')
                    ->get()
                    ->pluck('role'),
            ];
        }

        return view('admin.subsystem-roles.index', compact('clients', 'roles', 'mappings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subsystem' => 'required|string',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        SubsystemRole::syncSubsystemRoles($data['subsystem'], $data['roles'] ?? []);

        app(AuditService::class)->log(
            'subsystem_roles_updated',
            "更新子系统角色映射：{$data['subsystem']}"
        );

        return back()->with('success', '子系统角色映射已更新');
    }
}
