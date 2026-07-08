@extends('layouts.admin')

@section('title', '子系统详情')

@section('content')
<div x-data="{ deleting: false }">
    <flux:breadcrumbs class="mb-6">
        <flux:breadcrumbs.item href="{{ route('admin.clients.index') }}">子系统管理</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $client->name }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <flux:card class="p-6">
        <flux:heading size="lg" class="mb-4">{{ $client->name }}</flux:heading>

        <div class="space-y-4">
            <flux:field>
                <flux:label>Client ID</flux:label>
                <flux:input value="{{ $client->id }}" readonly copyable />
            </flux:field>

            <flux:field>
                <flux:label>Client Secret</flux:label>
                <flux:input value="{{ $client->secret }}" readonly copyable />
                <flux:text size="sm" variant="subtle" class="text-amber-600">请立即保存，关闭后将不再显示</flux:text>
            </flux:field>

            <flux:field>
                <flux:label>回调地址 (Redirect URI)</flux:label>
                <flux:input value="{{ $client->getRawOriginal('redirect_uris') ? (json_decode($client->getRawOriginal('redirect_uris'), true)[0] ?? '-') : '-' }}" readonly />
            </flux:field>
        </div>

        <flux:separator class="my-6" />

        <flux:heading size="sm" class="mb-3">OIDC 配置信息</flux:heading>
        <div class="bg-zinc-50 dark:bg-zinc-800 p-4 rounded-lg text-sm space-y-1">
            <p>Issuer URI: <code class="font-mono">{{ url('/') }}</code></p>
            <p>Authorization Endpoint: <code class="font-mono">{{ url('/oauth/authorize') }}</code></p>
            <p>Token Endpoint: <code class="font-mono">{{ url('/oauth/token') }}</code></p>
            <p>UserInfo Endpoint: <code class="font-mono">{{ url('/oauth/userinfo') }}</code></p>
        </div>

        <flux:separator class="my-6" />

        <flux:button variant="danger" size="sm" x-on:click="$flux.modal('delete-client').show()">移除子系统</flux:button>
    </flux:card>

    <flux:modal name="delete-client" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">移除子系统？</flux:heading>
                <flux:text class="mt-2">确定要移除「{{ $client->name }}」吗？所有已颁发的 Token 将失效。</flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('delete-client-form').submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">确认移除</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 移除中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    <form id="delete-client-form" action="{{ route('admin.clients.destroy', $client) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
</div>
@endsection
