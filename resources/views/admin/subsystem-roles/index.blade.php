@extends('layouts.admin')

@section('title', '子系统角色映射')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">子系统角色映射</h1>
    <p class="text-zinc-500 mt-1">配置每个子系统可用的角色，实现"用户在不同子系统拥有不同角色"</p>
</div>

@if($clients->isEmpty())
    <flux:card class="p-8 text-center">
        <flux:text variant="subtle">暂无已注册的子系统，请先在「子系统管理」中创建</flux:text>
    </flux:card>
@else
    @foreach($clients as $client)
    <flux:card class="mb-4" x-data="{ submitting: false }">
        <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-800">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold">{{ $client->name }}</h2>
                    <p class="text-sm text-zinc-500 mt-0.5">Client ID: <code class="font-mono text-xs">{{ substr($client->id, 0, 8) }}...</code></p>
                </div>
                <span class="text-sm text-zinc-400">{{ $mappings[$client->id]['roles']->count() }} 个角色</span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.subsystem-roles.store') }}" x-on:submit="submitting = true">
            @csrf
            <input type="hidden" name="subsystem" value="{{ $client->id }}">

            <div class="p-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($roles as $role)
                    <label class="flex items-center gap-2 p-3 rounded-lg border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 cursor-pointer transition-colors">
                        <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                            {{ $mappings[$client->id]['roles']->contains('id', $role->id) ? 'checked' : '' }}
                            class="rounded border-zinc-300 dark:border-zinc-600">
                        <div>
                            <span class="text-sm font-medium">{{ $role->name }}</span>
                            @if($role->name === 'super-admin')
                                <span class="ml-1 text-xs text-amber-600">(系统)</span>
                            @endif
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="px-5 py-3 border-t border-zinc-200 dark:border-zinc-800 flex justify-end">
                <flux:button type="submit" variant="primary" size="sm" x-bind:disabled="submitting">
                    <span x-show="!submitting">保存映射</span>
                    <span x-show="submitting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 保存中...
                    </span>
                </flux:button>
            </div>
        </form>
    </flux:card>
    @endforeach
@endif
@endsection
