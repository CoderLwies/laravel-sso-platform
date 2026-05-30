@extends('layouts.admin')

@section('title', '权限管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">权限管理</h2>
    <button onclick="showCreateForm()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ 新增权限</button>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif

<!-- 新增权限表单 -->
<div id="createForm" class="hidden bg-white rounded shadow p-4 mb-4 max-w-md">
    <form action="{{ route('admin.permissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="block text-sm font-medium mb-1">权限名称</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="格式：子系统:操作（如 order:read）" required>
            <p class="text-xs text-gray-400 mt-1">建议格式：<code>模块:动作</code>，如 <code>order:read</code>、<code>user:write</code></p>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">创建</button>
        <button type="button" onclick="hideCreateForm()" class="text-gray-500 ml-2">取消</button>
    </form>
</div>

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">权限名称</th>
            <th class="text-left px-4 py-3">Guard</th>
            <th class="text-left px-4 py-3">创建时间</th>
            <th class="text-left px-4 py-3">操作</th>
        </tr>
    </thead>
    <tbody>
        @foreach($permissions as $perm)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3 font-mono text-sm">{{ $perm->name }}</td>
            <td class="px-4 py-3 text-sm">{{ $perm->guard_name }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $perm->created_at->format('Y-m-d H:i') }}</td>
            <td class="px-4 py-3">
                <form action="{{ route('admin.permissions.destroy', $perm) }}" method="POST" class="inline" onsubmit="return confirm('确定删除权限「{{ $perm->name }}」？')">
                    @csrf @method('DELETE')
                    <button class="text-red-600 hover:underline text-sm">删除</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $permissions->links() }}

<script>
function showCreateForm() { document.getElementById('createForm').classList.remove('hidden'); }
function hideCreateForm() { document.getElementById('createForm').classList.add('hidden'); }
</script>
@endsection
