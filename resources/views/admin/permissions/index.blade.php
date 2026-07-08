@extends('layouts.admin')

@section('title', '权限管理')

@section('content')
<div x-data="{ search: '', showCreate: false, creating: false, deleteId: null, deleteName: '', deleting: false }">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">权限管理</flux:heading>
        <div class="flex items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="搜索权限..." x-model="search" class="w-64" />
            <flux:button variant="primary" icon-trailing="plus" x-on:click="showCreate = !showCreate">新增权限</flux:button>
        </div>
    </div>

    {{-- 新增权限表单 --}}
    <flux:card class="mb-6 max-w-lg" x-show="showCreate" x-cloak x-transition>
        <div class="p-6">
            <flux:heading size="sm" class="mb-4">新增权限</flux:heading>
            <form action="{{ route('admin.permissions.store') }}" method="POST" x-on:submit="creating = true">
                @csrf
                <flux:field class="mb-4">
                    <flux:label>权限名称</flux:label>
                    <flux:input type="text" name="name" placeholder="如 order:read、report:view" required />
                    <flux:error name="name" />
                    <flux:text size="xs" variant="subtle">格式：<code>模块:动作</code>，模块名建议为子系统英文标识</flux:text>
                </flux:field>

                <flux:field class="mb-6">
                    <flux:label>归属子系统</flux:label>
                    <flux:select name="subsystem" x-data x-on:change="$el.value === '__new__' ? $refs.newSub.classList.remove('hidden') : $refs.newSub.classList.add('hidden')">
                        <flux:select.option value="">— 不指定（通用权限）—</flux:select.option>
                        @foreach($subsystems as $sub)
                            <flux:select.option value="{{ $sub }}">{{ $sub }}</flux:select.option>
                        @endforeach
                        <flux:select.option value="__new__">+ 输入新子系统...</flux:select.option>
                    </flux:select>
                    <flux:input type="text" x-ref="newSub" name="new_subsystem" class="mt-2 hidden" placeholder="输入新的子系统名称" />
                </flux:field>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary" x-bind:disabled="creating">
                        <span x-show="!creating">创建</span>
                        <span x-show="creating" class="flex items-center gap-2">
                            <flux:icon name="arrow-path" class="animate-spin" /> 创建中...
                        </span>
                    </flux:button>
                    <flux:button type="button" variant="filled" x-on:click="showCreate = false">取消</flux:button>
                </div>
            </form>
        </div>
    </flux:card>

    @php
        $grouped = $permissions->groupBy(function($p) { return $p->subsystem ?? '__通用__'; });
    @endphp

    @foreach($grouped as $subsystem => $perms)
    <flux:card class="mb-4" x-data="{ items: '{{ $perms->pluck('name')->map(fn($n) => strtolower($n))->implode(',') }}' }" x-show="!search || items.includes(search.toLowerCase())">
        <div class="px-4 py-3 border-b border-zinc-200 dark:border-zinc-700 flex items-center gap-2">
            @if($subsystem === '__通用__')
                <flux:text size="sm" class="font-medium" variant="subtle">通用权限</flux:text>
            @else
                <flux:text size="sm" class="font-medium">{{ $subsystem }}</flux:text>
            @endif
            <flux:badge size="sm" color="zinc">{{ $perms->count() }} 项</flux:badge>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>权限名称</flux:table.column>
                <flux:table.column>创建时间</flux:table.column>
                <flux:table.column>操作</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach($perms as $perm)
                <flux:table.row x-data="{ item: '{{ strtolower($perm->name) }}' }" x-show="!search || item.includes(search.toLowerCase())">
                    <flux:table.cell class="font-mono text-sm">{{ $perm->name }}</flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $perm->created_at->format('Y-m-d H:i') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" variant="danger"
                            x-on:click="deleteId = {{ $perm->id }}; deleteName = '{{ $perm->name }}'; $flux.modal('delete-perm').show()">
                            删除
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>
    @endforeach

    <div class="mt-4">{{ $permissions->links() }}</div>

    <flux:modal name="delete-perm" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">删除权限？</flux:heading>
                <flux:text class="mt-2">
                    确定要删除权限「<span x-text="deleteName"></span>」吗？
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('delete-perm-form-' + deleteId).submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">删除权限</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 删除中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    @foreach($grouped as $perms)
    @foreach($perms as $perm)
    <form id="delete-perm-form-{{ $perm->id }}" action="{{ route('admin.permissions.destroy', $perm) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
    @endforeach
    @endforeach
</div>
@endsection
