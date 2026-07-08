@extends('layouts.admin')

@section('title', '编辑用户')

@section('content')
<div x-data="{ saving: false, resetting: false }">
    <flux:breadcrumbs class="mb-6">
        <flux:breadcrumbs.item href="{{ route('admin.users.index') }}">用户管理</flux:breadcrumbs.item>
        <flux:breadcrumbs.item href="{{ route('admin.users.show', $user) }}">{{ $user->name }}</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>编辑</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <flux:card class="max-w-lg p-6">
        <flux:heading size="lg" class="mb-4">编辑用户</flux:heading>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" x-on:submit="saving = true">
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

        <flux:separator class="my-6" />

        <flux:heading size="sm" class="mb-3">重置密码</flux:heading>

        <form action="{{ route('admin.users.update-password', $user) }}" method="POST" x-on:submit="resetting = true">
            @csrf

            <flux:field class="mb-4">
                <flux:label>新密码</flux:label>
                <flux:input type="password" name="password" required />
                <flux:error name="password" />
            </flux:field>

            <flux:field class="mb-6">
                <flux:label>确认新密码</flux:label>
                <flux:input type="password" name="password_confirmation" required />
            </flux:field>

            <flux:button type="submit" variant="danger" x-bind:disabled="resetting">
                <span x-show="!resetting">重置密码</span>
                <span x-show="resetting" class="flex items-center gap-2">
                    <flux:icon name="arrow-path" class="animate-spin" /> 重置中...
                </span>
            </flux:button>
        </form>
    </flux:card>
</div>
@endsection
