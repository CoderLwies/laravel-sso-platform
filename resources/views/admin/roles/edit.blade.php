@extends('layouts.admin')

@section('title', '编辑角色')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.roles.index') }}" class="text-blue-600 hover:underline">&larr; 返回角色列表</a>
</div>

<div class="bg-white rounded shadow p-6">
    <h2 class="text-2xl font-bold mb-4">编辑角色：{{ $role->name }}</h2>

    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.roles.update', $role) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-4 max-w-md">
            <label class="block text-sm font-medium mb-1">角色名称</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name', $role->name) }}" {{ $role->name === 'super-admin' ? 'disabled' : '' }}>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">权限（按子系统分组）</label>
            @php $grouped = $permissions->groupBy(function($p) { return $p->subsystem ?? '__通用__'; }); @endphp
            @foreach($grouped as $subsystem => $perms)
            <div class="mb-4 border rounded">
                <div class="px-3 py-2 bg-gray-50 border-b font-medium text-sm">
                    @if($subsystem === '__通用__') 📦 通用权限
                    @else 📂 {{ $subsystem }}
                    @endif
                    <span class="text-xs text-gray-400 font-normal ml-1">({{ $perms->count() }})</span>
                </div>
                <div class="p-3 grid grid-cols-3 gap-2">
                    @foreach($perms as $perm)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                            {{ in_array($perm->id, $rolePermissions) ? 'checked' : '' }}>
                        <code class="text-xs">{{ $perm->name }}</code>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">保存修改</button>
    </form>
</div>
@endsection
