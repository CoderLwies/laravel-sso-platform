@extends('layouts.admin')

@section('title', '角色管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">角色管理</h2>
    <a href="{{ route('admin.roles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ 新增角色</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">角色名称</th>
            <th class="text-left px-4 py-3">权限数</th>
            <th class="text-left px-4 py-3">创建时间</th>
            <th class="text-left px-4 py-3">操作</th>
        </tr>
    </thead>
    <tbody>
        @foreach($roles as $role)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">
                {{ $role->name }}
                @if($role->name === 'super-admin')
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded">系统</span>
                @endif
            </td>
            <td class="px-4 py-3 text-sm">{{ $role->permissions->count() }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $role->created_at->format('Y-m-d H:i') }}</td>
            <td class="px-4 py-3">
                <a href="{{ route('admin.roles.edit', $role) }}" class="text-blue-600 hover:underline text-sm mr-3">编辑</a>
                @if($role->name !== 'super-admin')
                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline" onsubmit="return confirm('确定删除角色「{{ $role->name }}」？')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline text-sm">删除</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $roles->links() }}
@endsection
