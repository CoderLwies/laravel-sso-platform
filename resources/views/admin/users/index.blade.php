@extends('layouts.admin')

@section('title', '用户管理')

@section('content')
<div x-data="{ search: '', deleteId: null, deleteName: '', deleting: false }">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">用户管理</flux:heading>
        <div class="flex items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="搜索用户..." x-model="search" class="w-64" />
            <flux:button href="{{ route('admin.users.create') }}" variant="primary" icon-trailing="plus">新增用户</flux:button>
        </div>
    </div>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>姓名</flux:table.column>
                <flux:table.column>邮箱</flux:table.column>
                <flux:table.column>角色</flux:table.column>
                <flux:table.column>最后登录</flux:table.column>
                <flux:table.column>创建时间</flux:table.column>
                <flux:table.column>操作</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach($users as $user)
                <flux:table.row x-data="{ item: '{{ strtolower($user->name) }} {{ strtolower($user->email) }}' }" x-show="!search || item.includes(search.toLowerCase())">
                    <flux:table.cell>{{ $user->name }}</flux:table.cell>
                    <flux:table.cell class="text-sm">{{ $user->email }}</flux:table.cell>
                    <flux:table.cell>
                        @foreach($user->roles as $role)
                            <flux:badge size="sm" color="blue">{{ $role->name }}</flux:badge>
                        @endforeach
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $user->last_login_at?->format('Y-m-d H:i') ?? '从未登录' }}</flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $user->created_at->format('Y-m-d') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:dropdown>
                            <flux:button size="sm" variant="filled" icon="ellipsis-vertical" />
                            <flux:menu>
                                <flux:menu.item href="{{ route('admin.users.show', $user) }}" icon="eye">角色</flux:menu.item>
                                <flux:menu.item href="{{ route('admin.users.edit', $user) }}" icon="pencil-square">编辑</flux:menu.item>
                                @if($user->id !== auth()->id())
                                <flux:menu.separator />
                                <flux:menu.item variant="danger" icon="trash"
                                    x-on:click="deleteId = {{ $user->id }}; deleteName = '{{ $user->name }}'; $flux.modal('delete-user').show()">
                                    删除
                                </flux:menu.item>
                                @endif
                            </flux:menu>
                        </flux:dropdown>
                    </flux:table.cell>
                </flux:table.row>
                @endforeach
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">{{ $users->links() }}</div>

    {{-- 删除确认弹窗 --}}
    <flux:modal name="delete-user" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">删除用户？</flux:heading>
                <flux:text class="mt-2">
                    确定要删除用户「<span x-text="deleteName"></span>」吗？<br>此操作不可恢复。
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('delete-user-form-' + deleteId).submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">删除用户</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 删除中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- 隐藏的删除表单 --}}
    @foreach($users as $user)
    @if($user->id !== auth()->id())
    <form id="delete-user-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
    @endif
    @endforeach
</div>
@endsection
