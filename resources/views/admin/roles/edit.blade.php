@extends('layouts.admin')

@section('title', '编辑角色')

@section('content')
<flux:breadcrumbs class="mb-6">
    <flux:breadcrumbs.item href="{{ route('admin.roles.index') }}">角色管理</flux:breadcrumbs.item>
    <flux:breadcrumbs.item>{{ $role->name }}</flux:breadcrumbs.item>
</flux:breadcrumbs>

@if($errors->any())
    <flux:callout icon="exclamation-triangle" color="red" class="mb-4">{{ $errors->first() }}</flux:callout>
@endif

<flux:card class="p-6" x-data="{ submitting: false }">
    <flux:heading size="lg" class="mb-4">编辑角色：{{ $role->name }}</flux:heading>

    <form action="{{ route('admin.roles.update', $role) }}" method="POST" x-on:submit="submitting = true">
        @csrf @method('PUT')

        <flux:field class="mb-6 max-w-md">
            <flux:label>角色名称</flux:label>
            <flux:input type="text" name="name" value="{{ old('name', $role->name) }}" :disabled="$role->name === 'super-admin'" />
            <flux:error name="name" />
        </flux:field>

        <div class="mb-6">
            <flux:heading size="sm" class="mb-3">权限（按子系统分组）</flux:heading>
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
                    <flux:checkbox :label="$perm->name" name="permissions[]" value="{{ $perm->id }}"
                        :checked="in_array($perm->id, $rolePermissions)" />
                    @endforeach
                </div>
            </flux:card>
            @endforeach
        </div>

        <flux:button type="submit" variant="primary" x-bind:disabled="submitting">
            <span x-show="!submitting">保存修改</span>
            <span x-show="submitting" class="flex items-center gap-2">
                <flux:icon name="arrow-path" class="animate-spin" /> 保存中...
            </span>
        </flux:button>
    </form>
</flux:card>
@endsection
