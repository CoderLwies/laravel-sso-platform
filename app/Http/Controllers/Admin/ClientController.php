<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use Laravel\Passport\Client;
use App\Models\User;
use Illuminate\Support\Str;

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

        return redirect()->route('admin.clients.show', $client)
            ->with('success', '子系统注册成功');
    }

    public function show(Client $client)
    {
        return view('admin.clients.show', compact('client'));
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('admin.clients.index')
            ->with('success', '子系统已移除');
    }
}
