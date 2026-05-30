@extends('layouts.admin')

@section('title', '审计日志')

@section('content')
<h2 class="text-2xl font-bold mb-6">审计日志</h2>

<table class="w-full bg-white rounded shadow text-sm">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">时间</th>
            <th class="text-left px-4 py-3">用户</th>
            <th class="text-left px-4 py-3">操作</th>
            <th class="text-left px-4 py-3">描述</th>
            <th class="text-left px-4 py-3">IP</th>
        </tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 text-gray-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
            <td class="px-4 py-3">{{ $log->user?->name ?? '系统' }}</td>
            <td class="px-4 py-3">
                <span class="text-xs px-2 py-0.5 rounded
                    @switch($log->action)
                        @case('login') bg-green-100 text-green-800 @break
                        @case('token_issue') bg-blue-100 text-blue-800 @break
                        @case('role_change') bg-yellow-100 text-yellow-800 @break
                        @default bg-gray-100 text-gray-800
                    @endswitch
                ">{{ $log->action }}</span>
            </td>
            <td class="px-4 py-3">{{ $log->description }}</td>
            <td class="px-4 py-3 font-mono text-xs">{{ $log->ip_address }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $logs->links() }}
@endsection
