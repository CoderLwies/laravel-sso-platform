@extends('layouts.admin')

@section('title', '个人资料')

@section('content')
<div class="max-w-2xl">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">个人资料</h1>
        <p class="text-zinc-500 mt-1">管理您的账号信息</p>
    </div>

    {{-- 基本信息 --}}
    <flux:card class="mb-6 p-6" x-data="{ saving: false }">
        <flux:heading size="lg" class="mb-4">基本信息</flux:heading>

        <form method="POST" action="{{ route('profile.update') }}" x-on:submit="saving = true">
            @csrf @method('PUT')

            <flux:field class="mb-4">
                <flux:label>姓名</flux:label>
                <flux:input type="text" name="name" value="{{ old('name', $user->name) }}" required />
                <flux:error name="name" />
            </flux:field>

            <flux:field class="mb-6">
                <flux:label>邮箱</flux:label>
                <flux:input type="email" name="email" value="{{ old('email', $user->email) }}" required />
                <flux:error name="email" />
            </flux:field>

            <flux:button type="submit" variant="primary" x-bind:disabled="saving">
                <span x-show="!saving">保存修改</span>
                <span x-show="saving" class="flex items-center gap-2">
                    <flux:icon name="arrow-path" class="animate-spin" /> 保存中...
                </span>
            </flux:button>
        </form>
    </flux:card>

    {{-- 修改密码 --}}
    <flux:card class="p-6" x-data="{ saving: false }">
        <flux:heading size="lg" class="mb-4">修改密码</flux:heading>

        <form method="POST" action="{{ route('profile.password') }}" x-on:submit="saving = true">
            @csrf @method('PUT')

            <flux:field class="mb-4">
                <flux:label>当前密码</flux:label>
                <flux:input type="password" name="current_password" required />
                <flux:error name="current_password" />
            </flux:field>

            <flux:field class="mb-4">
                <flux:label>新密码</flux:label>
                <flux:input type="password" name="password" required />
                <flux:error name="password" />
                <flux:text size="sm" variant="subtle">至少 8 位，包含大小写字母和数字</flux:text>
            </flux:field>

            <flux:field class="mb-6">
                <flux:label>确认新密码</flux:label>
                <flux:input type="password" name="password_confirmation" required />
            </flux:field>

            <flux:button type="submit" variant="primary" x-bind:disabled="saving">
                <span x-show="!saving">修改密码</span>
                <span x-show="saving" class="flex items-center gap-2">
                    <flux:icon name="arrow-path" class="animate-spin" /> 修改中...
                </span>
            </flux:button>
        </form>
    </flux:card>

    {{-- 账号信息 --}}
    <flux:card class="mt-6 p-6">
        <flux:heading size="lg" class="mb-4">账号信息</flux:heading>
        <div class="space-y-3 text-sm">
            <div class="flex justify-between">
                <span class="text-zinc-500">用户 ID</span>
                <span class="font-mono">{{ $user->id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">注册时间</span>
                <span>{{ $user->created_at->format('Y-m-d H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">最后登录</span>
                <span>{{ $user->last_login_at?->format('Y-m-d H:i') ?? '从未登录' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-zinc-500">角色</span>
                <div class="flex gap-1">
                    @foreach($user->roles as $role)
                        <flux:badge size="sm" color="blue">{{ $role->name }}</flux:badge>
                    @endforeach
                </div>
            </div>
        </div>
    </flux:card>
</div>
@endsection
