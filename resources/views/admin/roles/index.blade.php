@extends('layouts.admin')

@section('title', '角色管理')

@section('content')
<div x-data="{ search: '', deleteId: null, deleteName: '', deleting: false }">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">角色管理</flux:heading>
        <div class="flex items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="搜索角色..." x-model="search" class="w-64" />
            <flux:button href="{{ route('admin.roles.create') }}" variant="primary" icon-trailing="plus">新增角色</flux:button>
        </div>
    </div>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>角色名称</flux:table.column>
                <flux:table.column>权限数</flux:table.column>
                <flux:table.column>创建时间</flux:table.column>
                <flux:table.column>操作</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach($roles as $role)
                <flux:table.row x-data="{ item: '{{ strtolower($role->name) }}' }" x-show="!search || item.includes(search.toLowerCase())">
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            {{ $role->name }}
                            @if($role->name === 'super-admin')
                                <flux:badge size="sm" color="amber">系统</flux:badge>
                            @endif
                        </div>
                    </flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $role->permissions->count() }}</flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $role->created_at->format('Y-m-d H:i') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button href="{{ route('admin.roles.edit', $role) }}" size="sm" variant="filled" class="mr-2">编辑</flux:button>
                        @if($role->name !== 'super-admin')
                        <flux:button size="sm" variant="danger"
                            x-on:click="deleteId = {{ $role->id }}; deleteName = '{{ $role->name }}'; $flux.modal('delete-role').show()">
                            删除
                        </flux:button>
                        @endif
                    </flux:table.cell>
                </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">{{ $roles->links() }}</div>

    <flux:modal name="delete-role" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">删除角色？</flux:heading>
                <flux:text class="mt-2">
                    确定要删除角色「<span x-text="deleteName"></span>」吗？
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('delete-role-form-' + deleteId).submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">删除角色</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 删除中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    @foreach($roles as $role)
    @if($role->name !== 'super-admin')
    <form id="delete-role-form-{{ $role->id }}" action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
    @endif
    @endforeach
</div>
@endsection
