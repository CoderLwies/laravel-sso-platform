@extends('layouts.admin')

@section('title', '新增角色')

@section('content')
<flux:breadcrumbs class="mb-6">
    <flux:breadcrumbs.item href="{{ route('admin.roles.index') }}">角色管理</flux:breadcrumbs.item>
    <flux:breadcrumbs.item>新增角色</flux:breadcrumbs.item>
</flux:breadcrumbs>

<flux:card class="p-6" x-data="{ submitting: false }">
    <flux:heading size="lg" class="mb-4">新增角色</flux:heading>

    <form action="{{ route('admin.roles.store') }}" method="POST" x-on:submit="submitting = true">
        @csrf

        <flux:field class="mb-6 max-w-md">
            <flux:label>角色名称</flux:label>
            <flux:input type="text" name="name" placeholder="例如：订单审核员" value="{{ old('name') }}" />
            <flux:error name="name" />
        </flux:field>

        <div class="mb-6">
            <flux:heading size="sm" class="mb-3">权限（按子系统分组）</flux:heading>
            @if($permissions->isEmpty())
                <flux:text variant="subtle">暂无权限点，请先在「权限管理」中创建</flux:text>
            @else
                @php $grouped = $permissions->groupBy(function($p) { return $p->subsystem ?? '__通用__'; }); @endphp
                @foreach($grouped as $subsystem => $perms)
                <flux:card class="mb-4" variant="outline">
                    <div class="px-4 py-3 border-b border-zinc-200 dark:border-zinc-700">
                        <flux:text size="sm" class="font-medium">
                            @if($subsystem === '__通用__') 通用权限
                            @else {{ $subsystem }}
                            @endif
                            <flux:text size="xs" variant="subtle">({{ $perms->count() }})</flux:text>
                        </flux:text>
                    </div>
                    <div class="p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach($perms as $perm)
                        <flux:checkbox :label="$perm->name" name="permissions[]" value="{{ $perm->id }}" />
                        @endforeach
                    </div>
                </flux:card>
                @endforeach
            @endif
        </div>

        <flux:button type="submit" variant="primary" x-bind:disabled="submitting">
            <span x-show="!submitting">创建角色</span>
            <span x-show="submitting" class="flex items-center gap-2">
                <flux:icon name="arrow-path" class="animate-spin" /> 创建中...
            </span>
        </flux:button>
    </form>
</flux:card>
@endsection
