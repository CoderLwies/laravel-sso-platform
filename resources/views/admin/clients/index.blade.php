@extends('layouts.admin')

@section('title', '子系统管理')

@section('content')
<div x-data="{ search: '' }">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">子系统管理</flux:heading>
        <div class="flex items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="搜索子系统..." x-model="search" class="w-64" />
            <flux:button href="{{ route('admin.clients.create') }}" variant="primary" icon-trailing="plus">新增子系统</flux:button>
        </div>
    </div>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>名称</flux:table.column>
                <flux:table.column>Client ID</flux:table.column>
                <flux:table.column>回调地址</flux:table.column>
                <flux:table.column>创建时间</flux:table.column>
                <flux:table.column>操作</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach($clients as $client)
                <flux:table.row x-data="{ item: '{{ strtolower($client->name) }}' }" x-show="!search || item.includes(search.toLowerCase())">
                    <flux:table.cell>{{ $client->name }}</flux:table.cell>
                    <flux:table.cell class="font-mono text-sm">{{ substr($client->id, 0, 8) }}...</flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $client->getRawOriginal('redirect_uris') ? (json_decode($client->getRawOriginal('redirect_uris'), true)[0] ?? '-') : '-' }}</flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $client->created_at->format('Y-m-d H:i') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button href="{{ route('admin.clients.show', $client) }}" size="sm" variant="filled">详情</flux:button>
                    </flux:table.cell>
                </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">{{ $clients->links() }}</div>
</div>
@endsection
