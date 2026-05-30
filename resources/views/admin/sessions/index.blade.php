@extends('layouts.admin')

@section('title', '活跃会话')

@section('content')
<h2 class="text-2xl font-bold mb-6">活跃会话</h2>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<table class="w-full bg-white rounded shadow text-sm">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">用户</th>
            <th class="text-left px-4 py-3">IP 地址</th>
            <th class="text-left px-4 py-3">User Agent</th>
            <th class="text-left px-4 py-3">最后活动</th>
            <th class="text-left px-4 py-3">操作</th>
        </tr>
    </thead>
    <tbody>
        @forelse($sessions as $session)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ $session->user?->name ?? '未知' }}</td>
            <td class="px-4 py-3 font-mono">{{ $session->ip_address }}</td>
            <td class="px-4 py-3 text-gray-500 max-w-xs truncate">{{ $session->user_agent }}</td>
            <td class="px-4 py-3 text-gray-500">{{ $session->last_activity_at->diffForHumans() }}</td>
            <td class="px-4 py-3">
                <form action="{{ route('admin.sessions.destroy', $session->id) }}" method="POST"
                      onsubmit="return confirm('强制该用户下线？')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline text-sm">强制下线</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">暂无活跃会话</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
