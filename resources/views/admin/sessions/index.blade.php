@extends('layouts.admin')

@section('title', '活跃会话')

@section('content')
<div x-data="{ deleteId: null, deleting: false }">
    <flux:heading size="xl" class="mb-6">活跃会话</flux:heading>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>用户</flux:table.column>
                <flux:table.column>IP 地址</flux:table.column>
                <flux:table.column>User Agent</flux:table.column>
                <flux:table.column>最后活动</flux:table.column>
                <flux:table.column>操作</flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @forelse($sessions as $session)
                <flux:table.row>
                    <flux:table.cell>{{ $session->user?->name ?? '未知' }}</flux:table.cell>
                    <flux:table.cell class="font-mono text-sm">{{ $session->ip_address }}</flux:table.cell>
                    <flux:table.cell class="text-zinc-500 max-w-xs truncate">{{ $session->user_agent }}</flux:table.cell>
                    <flux:table.cell class="text-zinc-500">{{ $session->last_activity_at->diffForHumans() }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:button size="sm" variant="danger"
                            x-on:click="deleteId = '{{ $session->id }}'; $flux.modal('kick-session').show()">
                            强制下线
                        </flux:button>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-zinc-400 py-8">暂无活跃会话</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal name="kick-session" class="min-w-[22rem]">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">强制下线？</flux:heading>
                <flux:text class="mt-2">确定要强制该用户下线吗？用户将需要重新登录。</flux:text>
            </div>
            <div class="flex gap-2">
                <flux:spacer />
                <flux:modal.close>
                    <flux:button variant="ghost">取消</flux:button>
                </flux:modal.close>
                <flux:button variant="danger" x-on:click="deleting = true; document.getElementById('kick-form-' + deleteId).submit();" x-bind:disabled="deleting">
                    <span x-show="!deleting">强制下线</span>
                    <span x-show="deleting" class="flex items-center gap-2">
                        <flux:icon name="arrow-path" class="animate-spin" /> 处理中...
                    </span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

    @foreach($sessions as $session)
    <form id="kick-form-{{ $session->id }}" action="{{ route('admin.sessions.destroy', $session->id) }}" method="POST" class="hidden">@csrf @method('DELETE')</form>
    @endforeach
</div>
@endsection
