@extends('layouts.admin')

@section('title', '子系统详情')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}" class="text-blue-600 hover:underline">&larr; 返回列表</a>
</div>

<div class="bg-white rounded shadow p-6">
    <h2 class="text-2xl font-bold mb-4">{{ $client->name }}</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm text-gray-500 mb-1">Client ID</label>
            <code class="bg-gray-100 px-3 py-2 rounded block font-mono text-sm">{{ $client->id }}</code>
        </div>
        <div>
            <label class="block text-sm text-gray-500 mb-1">Client Secret</label>
            <code class="bg-gray-100 px-3 py-2 rounded block font-mono text-sm">{{ $client->secret }}</code>
            <p class="text-xs text-yellow-600 mt-1">⚠️ 请立即保存，关闭后将不再显示</p>
        </div>
        <div>
            <label class="block text-sm text-gray-500 mb-1">回调地址 (Redirect URI)</label>
            <code class="bg-gray-100 px-3 py-2 rounded block font-mono text-sm">{{ $client->getRawOriginal('redirect_uris') ? (json_decode($client->getRawOriginal('redirect_uris'), true)[0] ?? '-') : '-' }}</code>
        </div>
    </div>

    <div class="mt-6 border-t pt-4">
        <h3 class="font-semibold mb-2">OIDC 配置信息</h3>
        <div class="bg-gray-50 p-4 rounded text-sm">
            <p>Issuer URI: <code class="font-mono">{{ url('/') }}</code></p>
            <p>Authorization Endpoint: <code class="font-mono">{{ url('/oauth/authorize') }}</code></p>
            <p>Token Endpoint: <code class="font-mono">{{ url('/oauth/token') }}</code></p>
            <p>UserInfo Endpoint: <code class="font-mono">{{ url('/oauth/userinfo') }}</code></p>
        </div>
    </div>

    <div class="mt-6 pt-4 border-t">
        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
              onsubmit="return confirm('确定移除该子系统？所有已颁发的 Token 将失效。')">
            @csrf @method('DELETE')
            <button class="text-red-600 hover:underline text-sm">移除子系统</button>
        </form>
    </div>
</div>
@endsection
