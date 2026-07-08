@extends('layouts.admin')

@section('title', '用户详情')

@section('content')
<div x-data="{ saving: false, deleting: false }">
    <flux:breadcrumbs class="mb-6">
        <flux:breadcrumbs.item href="{{ route('admin.users.index') }}">用户管理</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $user->name }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    @if($errors->any())
        <flux:callout icon="exclamation-triangle" color="red" class="mb-4">{{ $errors->first() }}</flux:callout>
    @endif

    <flux:card class="p-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <flux:heading size="lg">{{ $user->name }}</flux:heading>
                <flux:text variant="subtle">{{ $user->email }}</flux:text>
                <flux:text size="sm" variant="subtle" class="mt-1 block">
                    创建于 {{ $user->created_at->format('Y-m-d H:i') }} · 最后登录 {{ $user->last_login_at?->diffForHumans() ?? '从未登录' }}
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:button href="{{ route('admin.users.edit', $user) }}" size="sm" variant="filled">编辑资料</flux:button>
                @if($user->id !== auth()->id())
                <flux:button size="sm" variant="danger" x-on:click="$flux.modal('delete-user').show()">删除用户</flux:button>
                @endif
            </div>
        </div>

        <flux:separator class="my-4" />

        <flux:heading size="sm" class="mb-3">角色分配</flux:heading>

        <form action="{{ route('admin.users.assign-roles', $user) }}" method="POST" x-on:submit="saving = true">
            @csrf

            <div class="space-y-2 mb-4">
                @foreach($roles as $role)
                <flux:checkbox :label="$role->name" name="roles[]" value="{{ $role->id }}"
                    :checked="in_array($role->id, $userRoles)" />
                @endforeach
            </div>

            <flux:button type="submit" variant="primary" x-bind:disabled="saving">
                <span x-show="!saving">保存角色分配</span>
                <span x-show="saving" class="flex items-center gap-2">
                    <flux:icon name="arrow-path" class="animate-spin" /> 保存中...
                </span>
            </flux:button>
        </form>

        <flux:separator class="my-6" />

        <flux:heading size="sm" class="mb-3">权限摘要</flux:heading>
        @php $allPerms = $user->getAllPermissions(); @endphp
        @if($allPerms->isEmpty())
            <flux:text variant="subtle" size="sm">该用户暂无直接权限（继承自角色）</flux:text>
        @else
            <div class="flex flex-wrap gap-1">
                @foreach($allPerms as $perm)
                    <flux:badge size="sm" color="zinc">{{ $perm->name }}</flux:badge>
                @endforeach
            </div>
        @endif
    </flux:card>

    <flux:modal name="delete-user" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">删除用户？</flux:heading>
                <flux:text class="mt-2">确定要删除用户「{{ $user->name }}」吗？此操作不可恢复。</flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('delete-user-form').submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">删除用户</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 删除中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    <form id="delete-user-form" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
</div>
@endsection
