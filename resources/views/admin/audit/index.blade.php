@extends('layouts.admin')

@section('title', '审计日志')

@section('content')
<flux:heading size="xl" class="mb-6">审计日志</flux:heading>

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
            @foreach($logs as $log)
            <flux:table.row>
                <flux:table.cell class="text-zinc-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</flux:table.cell>
                <flux:table.cell>{{ $log->user?->name ?? '系统' }}</flux:table.cell>
                <flux:table.cell>
                    @php
                        $actionColor = match($log->action) {
                            'login' => 'green',
                            'token_issue' => 'blue',
                            'role_change' => 'orange',
                            default => 'zinc',
                        };
                    @endphp
                    <flux:badge size="sm" :color="$actionColor">{{ $log->action }}</flux:badge>
                </flux:table.cell>
                <flux:table.cell>{{ $log->description }}</flux:table.cell>
                <flux:table.cell class="font-mono text-xs">{{ $log->ip_address }}</flux:table.cell>
            </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</flux:card>

<div class="mt-4">{{ $logs->links() }}</div>
@endsection
