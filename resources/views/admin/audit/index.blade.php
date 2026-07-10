@extends('layouts.admin')

@section('title', '审计日志')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold">审计日志</h1>
        <p class="text-zinc-500 mt-1">系统操作记录</p>
    </div>
    <a href="{{ route('admin.audit.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-sm font-medium hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
        导出 CSV
    </a>
</div>

{{-- 筛选表单 --}}
<flux:card class="mb-6 p-4">
    <form method="GET" action="{{ route('admin.audit.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <flux:field>
            <flux:label size="sm">操作类型</flux:label>
            <flux:select name="action" size="sm">
                <flux:select.option value="">全部</flux:select.option>
                @foreach($actions as $action)
                    <flux:select.option value="{{ $action }}" :selected="request('action') === $action">{{ $action }}</flux:select.option>
                @endforeach
            </flux:select>
        </flux:field>

        <flux:field>
            <flux:label size="sm">用户</flux:label>
            <flux:select name="user_id" size="sm">
                <flux:select.option value="">全部</flux:select.option>
                @foreach($users as $user)
                    <flux:select.option value="{{ $user->id }}" :selected="request('user_id') == $user->id">{{ $user->name }}</flux:select.option>
                @endforeach
            </flux:select>
        </flux:field>

        <flux:field>
            <flux:label size="sm">开始日期</flux:label>
            <flux:input type="date" name="date_from" value="{{ request('date_from') }}" size="sm" />
        </flux:field>

        <flux:field>
            <flux:label size="sm">结束日期</flux:label>
            <flux:input type="date" name="date_to" value="{{ request('date_to') }}" size="sm" />
        </flux:field>

        <div class="flex items-end gap-2">
            <flux:button type="submit" variant="primary" size="sm">筛选</flux:button>
            <flux:button href="{{ route('admin.audit.index') }}" variant="ghost" size="sm">重置</flux:button>
        </div>
    </form>
</flux:card>

<flux:card>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>时间</flux:table.column>
            <flux:table.column>用户</flux:table.column>
            <flux:table.column>操作</flux:table.column>
            <flux:table.column>描述</flux:table.column>
            <flux:table.column>IP</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($logs as $log)
            <flux:table.row>
                <flux:table.cell class="text-zinc-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</flux:table.cell>
                <flux:table.cell>{{ $log->user?->name ?? '系统' }}</flux:table.cell>
                <flux:table.cell>
                    @php
                        $actionColor = match($log->action) {
                            'login' => 'green',
                            'login_failed' => 'red',
                            'token_issue' => 'blue',
                            'token_revoke' => 'orange',
                            'role_change', 'role_created', 'role_updated', 'role_deleted' => 'amber',
                            'user_created', 'user_updated', 'user_deleted', 'password_reset' => 'violet',
                            'permission_created', 'permission_deleted' => 'cyan',
                            'client_created', 'client_deleted', 'client_updated' => 'indigo',
                            'session_terminated' => 'red',
                            default => 'zinc',
                        };
                    @endphp
                    <flux:badge size="sm" :color="$actionColor">{{ $log->action }}</flux:badge>
                </flux:table.cell>
                <flux:table.cell>{{ $log->description }}</flux:table.cell>
                <flux:table.cell class="font-mono text-xs">{{ $log->ip_address }}</flux:table.cell>
            </flux:table.row>
            @empty
            <flux:table.row>
                <flux:table.cell colspan="5" class="text-center text-zinc-400 py-8">暂无审计日志</flux:table.cell>
            </flux:table.row>
            @endforelse
        </flux:table.rows>
    </flux:table>
</flux:card>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection
