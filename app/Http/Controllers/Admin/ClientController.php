<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Support\Str;
use Laravel\Passport\Client;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::orderBy('created_at', 'desc')->paginate(15);

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $client = Client::forceCreate([
            'id' => Str::uuid(),
            'owner_type' => User::class,
            'owner_id' => auth()->id(),
            'name' => $request->name,
            'secret' => Str::random(40),
            'redirect_uris' => json_encode([$request->redirect_uri]),
            'grant_types' => json_encode(['authorization_code']),
            'revoked' => false,
        ]);

        app(AuditService::class)->clientCreated($request->name);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', '子系统注册成功');
    }

    public function show(Client $client)
    {
        return view('admin.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(StoreClientRequest $request, Client $client)
    {
        $client->update([
            'name' => $request->name,
            'redirect_uris' => json_encode([$request->redirect_uri]),
        ]);

        app(AuditService::class)->log('client_updated', "更新子系统：{$client->name}");

        return redirect()->route('admin.clients.show', $client)
            ->with('success', '子系统信息已更新');
    }

    public function regenerateSecret(Client $client)
    {
        $newSecret = Str::random(40);
        $client->update(['secret' => $newSecret]);

        app(AuditService::class)->log('client_secret_regenerated', "重新生成 Secret：{$client->name}");

        return redirect()->route('admin.clients.show', $client)
            ->with('success', 'Client Secret 已重新生成，请立即保存');
    }

    public function destroy(Client $client)
    {
        $name = $client->name;
        $client->delete();

        app(AuditService::class)->clientDeleted($name);

        return redirect()->route('admin.clients.index')
            ->with('success', '子系统已移除');
    }
}
