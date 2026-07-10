<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthScope;
use App\Services\AuditService;
use Illuminate\Http\Request;

class ScopeController extends Controller
{
    public function index()
    {
        $scopes = OAuthScope::orderBy('subsystem')->orderBy('name')->paginate(30);
        $subsystems = OAuthScope::whereNotNull('subsystem')
            ->distinct()
            ->pluck('subsystem')
            ->sort()
            ->values();

        return view('admin.scopes.index', compact('scopes', 'subsystems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:oauth_scopes,name',
            'description' => 'nullable|string|max:255',
            'subsystem' => 'nullable|string|max:255',
        ]);

        OAuthScope::create($data);

        app(AuditService::class)->log('scope_created', "创建 Scope：{$data['name']}");

        return back()->with('success', 'Scope 创建成功');
    }

    public function destroy(OAuthScope $scope)
    {
        $name = $scope->name;
        $scope->delete();

        app(AuditService::class)->log('scope_deleted', "删除 Scope：{$name}");

        return back()->with('success', 'Scope 已删除');
    }
}
