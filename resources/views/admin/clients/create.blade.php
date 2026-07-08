@extends('layouts.admin')

@section('title', '新增子系统')

@section('content')
<flux:breadcrumbs class="mb-6">
    <flux:breadcrumbs.item href="{{ route('admin.clients.index') }}">子系统管理</flux:breadcrumbs.item>
    <flux:breadcrumbs.item>新增子系统</flux:breadcrumbs.item>
</flux:breadcrumbs>

<flux:card class="max-w-lg p-6" x-data="{ submitting: false }">
    <flux:heading size="lg" class="mb-4">新增子系统</flux:heading>

    <form action="{{ route('admin.clients.store') }}" method="POST" x-on:submit="submitting = true">
        @csrf

        <flux:field class="mb-4">
            <flux:label>子系统名称</flux:label>
            <flux:input type="text" name="name" placeholder="例如：订单管理系统" value="{{ old('name') }}" />
            <flux:error name="name" />
        </flux:field>

        <flux:field class="mb-6">
            <flux:label>回调地址 (Redirect URI)</flux:label>
            <flux:input type="url" name="redirect_uri" placeholder="https://subsystem.example.com/auth/callback" value="{{ old('redirect_uri') }}" />
            <flux:error name="redirect_uri" />
            <flux:text size="sm" variant="subtle">子系统登录成功后的回调地址</flux:text>
        </flux:field>

        <flux:button type="submit" variant="primary" x-bind:disabled="submitting">
            <span x-show="!submitting">注册子系统</span>
            <span x-show="submitting" class="flex items-center gap-2">
                <flux:icon name="arrow-path" class="animate-spin" /> 注册中...
            </span>
        </flux:button>
    </form>
</flux:card>
@endsection
