@extends('layouts.admin')

@section('title', 'Scope 管理')

@section('content')
<div x-data="{ search: '', showCreate: false, creating: false, deleteId: null, deleteName: '', deleting: false }">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Scope 管理</h1>
            <p class="text-zinc-500 mt-1">管理 OAuth2 授权范围，控制子系统可访问的资源</p>
        </div>
        <div class="flex items-center gap-3">
            <flux:input icon="magnifying-glass" placeholder="搜索 Scope..." x-model="search" class="w-64" />
            <flux:button variant="primary" icon-trailing="plus" x-on:click="showCreate = !showCreate">新增 Scope</flux:button>
        </div>
    </div>

    {{-- 新增 Scope 表单 --}}
    <flux:card class="mb-6 max-w-lg" x-show="showCreate" x-cloak x-transition>
        <div class="p-6">
            <flux:heading size="sm" class="mb-4">新增 Scope</flux:heading>
            <form action="{{ route('admin.scopes.store') }}" method="POST" x-on:submit="creating = true">
                @csrf
                <flux:field class="mb-4">
                    <flux:label>Scope 名称</flux:label>
                    <flux:input type="text" name="name" placeholder="如 profile、email、orders:read" required />
                    <flux:error name="name" />
                    <flux:text size="xs" variant="subtle">建议格式：<code>资源:操作</code> 或标准名称如 <code>profile</code>、<code>email</code></flux:text>
                </flux:field>

                <flux:field class="mb-4">
                    <flux:label>描述</flux:label>
                    <flux:input type="text" name="description" placeholder="该 Scope 的用途说明" />
                </flux:field>

                <flux:field class="mb-6">
                    <flux:label>归属子系统</flux:label>
                    <flux:input type="text" name="subsystem" placeholder="留空表示通用 Scope" />
                    <flux:text size="xs" variant="subtle">指定该 Scope 属于哪个子系统，留空则所有子系统可用</flux:text>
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

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Scope 名称</flux:table.column>
                <flux:table.column>描述</flux:table.column>
                <flux:table.column>子系统</flux:table.column>
                <flux:table.column>创建时间</flux:table.column>
                <flux:table.column>操作</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse($scopes as $scope)
                <flux:table.row x-data="{ item: '{{ strtolower($scope->name) }} {{ strtolower($scope->description ?? '') }}' }" x-show="!search || item.includes(search.toLowerCase())">
                    <flux:table.cell class="font-mono text-sm">{{ $scope->name }}</flux:table.cell>
                    <flux:table.cell class="text-zinc-500">{{ $scope->description ?? '-' }}</flux:table.cell>
                    <flux:table.cell>
                        @if($scope->subsystem)
                            <flux:badge size="sm" color="blue">{{ $scope->subsystem }}</flux:badge>
                        @else
                            <flux:badge size="sm" color="zinc">通用</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell class="text-sm text-zinc-500">{{ $scope->created_at->format('Y-m-d H:i') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" variant="danger"
                            x-on:click="deleteId = {{ $scope->id }}; deleteName = '{{ $scope->name }}'; $flux.modal('delete-scope').show()">
                            删除
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-zinc-400 py-8">暂无 Scope</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <div class="mt-4">{{ $scopes->links() }}</div>

    <flux:modal name="delete-scope" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">删除 Scope？</flux:heading>
                <flux:text class="mt-2">
                    确定要删除「<span x-text="deleteName"></span>」吗？使用该 Scope 的 Token 将无法获取对应资源。
                </flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('delete-scope-form-' + deleteId).submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">删除</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 删除中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    @foreach($scopes as $scope)
    <form id="delete-scope-form-{{ $scope->id }}" action="{{ route('admin.scopes.destroy', $scope) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
    @endforeach
</div>
@endsection
