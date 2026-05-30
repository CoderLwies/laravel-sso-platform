<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use Laravel\Passport\Client;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::where('password_client', 0)
            ->where('personal_access_client', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $client = Client::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'secret' => Str::random(40),
            'provider' => null,
            'redirect' => $request->redirect_uri,
            'personal_access_client' => false,
            'password_client' => false,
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
