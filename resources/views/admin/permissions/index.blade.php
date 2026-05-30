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
<div id="createForm" class="hidden bg-white rounded shadow p-4 mb-4 max-w-lg">
    <form action="{{ route('admin.permissions.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="block text-sm font-medium mb-1">权限名称</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="如 order:read、report:view" required>
            <p class="text-xs text-gray-400 mt-1">格式：<code>模块:动作</code>，模块名建议为子系统英文标识</p>
        </div>
        <div class="mb-3">
            <label class="block text-sm font-medium mb-1">归属子系统</label>
            <select name="subsystem" class="w-full border rounded px-3 py-2">
                <option value="">— 不指定（通用权限）—</option>
                @foreach($subsystems as $sub)
                    <option value="{{ $sub }}">{{ $sub }}</option>
                @endforeach
                <option value="__new__">+ 输入新子系统...</option>
            </select>
            <input type="text" id="newSubsystem" name="new_subsystem" class="w-full border rounded px-3 py-2 mt-2 hidden" placeholder="输入新的子系统名称">
            <p class="text-xs text-gray-400 mt-1">已注册子系统的 OAuth Client 名称会自动出现在下拉中</p>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">创建</button>
        <button type="button" onclick="hideCreateForm()" class="text-gray-500 ml-2">取消</button>
    </form>
</div>

<!-- 按子系统分组展示 -->
@php
    $grouped = $permissions->groupBy(function($p) { return $p->subsystem ?? '__通用__'; });
@endphp

@foreach($grouped as $subsystem => $perms)
<div class="bg-white rounded shadow mb-6">
    <div class="px-4 py-3 bg-gray-50 border-b font-semibold flex items-center gap-2">
        @if($subsystem === '__通用__')
            <span class="text-gray-500">📦 通用权限</span>
        @else
            <span>📂 {{ $subsystem }}</span>
        @endif
        <span class="text-xs text-gray-400 font-normal">({{ $perms->count() }} 项)</span>
    </div>
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left px-4 py-2">权限名称</th>
                <th class="text-left px-4 py-2">创建时间</th>
                <th class="text-left px-4 py-2">操作</th>
            </tr>
        </thead>
        <tbody>
            @foreach($perms as $perm)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2 font-mono text-sm">{{ $perm->name }}</td>
                <td class="px-4 py-2 text-sm text-gray-500">{{ $perm->created_at->format('Y-m-d H:i') }}</td>
                <td class="px-4 py-2">
                    <form action="{{ route('admin.permissions.destroy', $perm) }}" method="POST" class="inline"
                          onsubmit="return confirm('确定删除权限「{{ $perm->name }}」？')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-sm">删除</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endforeach

{{ $permissions->links() }}

<script>
function showCreateForm() {
    document.getElementById('createForm').classList.remove('hidden');
}
function hideCreateForm() {
    document.getElementById('createForm').classList.add('hidden');
}
document.querySelector('select[name="subsystem"]').addEventListener('change', function() {
    const newInput = document.getElementById('newSubsystem');
    if (this.value === '__new__') {
        newInput.classList.remove('hidden');
        newInput.name = 'subsystem';
        this.name = '';
    } else {
        newInput.classList.add('hidden');
        newInput.name = '';
        this.name = 'subsystem';
    }
});
</script>
@endsection
