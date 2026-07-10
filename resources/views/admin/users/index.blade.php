@extends('layouts.admin')

@section('title', '用户管理')

@section('content')
<div x-data="{ search: '', deleteId: null, deleteName: '', deleting: false, selected: [], selectAll: false, batchDeleting: false }">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">用户管理</flux:heading>
        <div class="flex items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="搜索用户..." x-model="search" class="w-64" />
            <a href="{{ route('admin.users.export') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-sm font-medium hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                导出
            </a>
            <flux:button href="{{ route('admin.users.create') }}" variant="primary" icon-trailing="plus">新增用户</flux:button>
        </div>
    </div>

    {{-- 批量操作栏 --}}
    <div x-show="selected.length > 0" x-transition class="mb-4 flex items-center gap-3 p-3 bg-blue-50 dark:bg-blue-500/10 rounded-lg">
        <span class="text-sm font-medium">已选择 <span x-text="selected.length"></span> 个用户</span>
        <flux:spacer />
        <flux:button size="sm" variant="danger" x-on:click="$flux.modal('batch-delete').show()">批量删除</flux:button>
        <flux:button size="sm" variant="ghost" x-on:click="selected = []; selectAll = false">取消选择</flux:button>
    </div>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>
                    <input type="checkbox" x-model="selectAll" x-on:change="selected = selectAll ? [{{ $users->pluck('id')->implode(',') }}] : []" class="rounded border-zinc-300 dark:border-zinc-600">
                </flux:table.column>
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
                    <flux:table.cell>
                        <input type="checkbox" value="{{ $user->id }}" x-model="selected" class="rounded border-zinc-300 dark:border-zinc-600">
                    </flux:table.cell>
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

    {{-- 单个删除确认弹窗 --}}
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

    {{-- 批量删除确认弹窗 --}}
    <flux:modal name="batch-delete" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">批量删除用户？</flux:heading>
                <flux:text class="mt-2">
                    确定要删除选中的 <span x-text="selected.length"></span> 个用户吗？<br>此操作不可恢复。
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="batchDeleting = true; document.getElementById('batch-delete-form').submit();" x-bind:disabled="batchDeleting">
                    <span x-show="!batchDeleting">确认删除</span>
                    <span x-show="batchDeleting" class="flex items-center gap-2">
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

    {{-- 批量删除表单 --}}
    <form id="batch-delete-form" action="{{ route('admin.users.batch-destroy') }}" method="POST" class="hidden">
        @csrf @method('DELETE')
        <template x-for="id in selected" :key="id">
            <input type="hidden" name="user_ids[]" :value="id">
        </template>
    </form>
</div>
@endsection
