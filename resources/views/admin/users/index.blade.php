@extends('layouts.admin')

@section('title', '用户管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">用户管理</h2>
    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ 新增用户</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">姓名</th>
            <th class="text-left px-4 py-3">邮箱</th>
            <th class="text-left px-4 py-3">角色</th>
            <th class="text-left px-4 py-3">最后登录</th>
            <th class="text-left px-4 py-3">创建时间</th>
            <th class="text-left px-4 py-3">操作</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ $user->name }}</td>
            <td class="px-4 py-3 text-sm">{{ $user->email }}</td>
            <td class="px-4 py-3">
                @foreach($user->roles as $role)
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded">{{ $role->name }}</span>
                @endforeach
            </td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $user->last_login_at?->format('Y-m-d H:i') ?? '从未登录' }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $user->created_at->format('Y-m-d') }}</td>
            <td class="px-4 py-3">
                <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline text-sm mr-2">角色</a>
                <a href="{{ route('admin.users.edit', $user) }}" class="text-green-600 hover:underline text-sm mr-2">编辑</a>
                @if($user->id !== auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                      onsubmit="return confirm('确定删除用户「{{ $user->name }}」？')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline text-sm">删除</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection
