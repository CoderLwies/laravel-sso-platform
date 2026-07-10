@extends('layouts.admin')

@section('title', '编辑子系统')

@section('content')
<flux:breadcrumbs class="mb-6">
    <flux:breadcrumbs.item href="{{ route('admin.clients.index') }}">子系统管理</flux:breadcrumbs.item>
    <flux:breadcrumbs.item href="{{ route('admin.clients.show', $client) }}">{{ $client->name }}</flux:breadcrumbs.item>
    <flux:breadcrumbs.item>编辑</flux:breadcrumbs.item>
</flux:breadcrumbs>

<flux:card class="max-w-lg p-6" x-data="{ submitting: false }">
    <flux:heading size="lg" class="mb-4">编辑子系统</flux:heading>

    <form action="{{ route('admin.clients.update', $client) }}" method="POST" x-on:submit="submitting = true">
        @csrf @method('PUT')

        <flux:field class="mb-4">
            <flux:label>子系统名称</flux:label>
            <flux:input type="text" name="name" value="{{ old('name', $client->name) }}" required />
            <flux:error name="name" />
        </flux:field>

        <flux:field class="mb-6">
            <flux:label>回调地址 (Redirect URI)</flux:label>
            <flux:input type="url" name="redirect_uri" value="{{ old('redirect_uri', $client->getRawOriginal('redirect_uris') ? (json_decode($client->getRawOriginal('redirect_uris'), true)[0] ?? '') : '') }}" required />
            <flux:error name="redirect_uri" />
        </flux:field>

        <flux:button type="submit" variant="primary" x-bind:disabled="submitting">
            <span x-show="!submitting">保存修改</span>
            <span x-show="submitting" class="flex items-center gap-2">
                <flux:icon name="arrow-path" class="animate-spin" /> 保存中...
            </span>
        </flux:button>
    </form>
</flux:card>
@endsection
