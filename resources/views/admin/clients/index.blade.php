@extends('layouts.admin')

@section('title', '子系统管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">子系统管理</h2>
    <a href="{{ route('admin.clients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + 新增子系统
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">名称</th>
            <th class="text-left px-4 py-3">Client ID</th>
            <th class="text-left px-4 py-3">回调地址</th>
            <th class="text-left px-4 py-3">创建时间</th>
            <th class="text-left px-4 py-3">操作</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clients as $client)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ $client->name }}</td>
            <td class="px-4 py-3 text-sm font-mono">{{ substr($client->id, 0, 8) }}...</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $client->getRawOriginal('redirect_uris') ? (json_decode($client->getRawOriginal('redirect_uris'), true)[0] ?? '-') : '-' }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $client->created_at->format('Y-m-d H:i') }}</td>
            <td class="px-4 py-3">
                <a href="{{ route('admin.clients.show', $client) }}" class="text-blue-600 hover:underline text-sm">详情</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $clients->links() }}
@endsection
