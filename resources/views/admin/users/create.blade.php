@extends('layouts.admin')

@section('title', '新增用户')

@section('content')
<flux:breadcrumbs class="mb-6">
    <flux:breadcrumbs.item href="{{ route('admin.users.index') }}">用户管理</flux:breadcrumbs.item>
    <flux:breadcrumbs.item>新增用户</flux:breadcrumbs.item>
</flux:breadcrumbs>

<flux:card class="max-w-lg p-6" x-data="{ submitting: false }">
    <flux:heading size="lg" class="mb-4">新增用户</flux:heading>

    <form action="{{ route('admin.users.store') }}" method="POST" x-on:submit="submitting = true">
        @csrf

        <flux:field class="mb-4">
            <flux:label>姓名</flux:label>
            <flux:input type="text" name="name" value="{{ old('name') }}" required />
            <flux:error name="name" />
        </flux:field>

        <flux:field class="mb-4">
            <flux:label>邮箱</flux:label>
            <flux:input type="email" name="email" value="{{ old('email') }}" required />
            <flux:error name="email" />
        </flux:field>

        <flux:field class="mb-6">
            <flux:label>密码</flux:label>
            <flux:input type="password" name="password" required />
            <flux:error name="password" />
            <flux:text size="sm" variant="subtle">至少 8 位，包含大小写字母和数字</flux:text>
        </flux:field>

        <flux:button type="submit" variant="primary" x-bind:disabled="submitting">
            <span x-show="!submitting">创建用户</span>
            <span x-show="submitting" class="flex items-center gap-2">
                <flux:icon name="arrow-path" class="animate-spin" /> 创建中...
            </span>
        </flux:button>
    </form>
</flux:card>
@endsection
