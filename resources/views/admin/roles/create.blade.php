@extends('layouts.admin')

@section('title', '新增角色')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.roles.index') }}" class="text-blue-600 hover:underline">&larr; 返回角色列表</a>
</div>

<div class="bg-white rounded shadow p-6">
    <h2 class="text-2xl font-bold mb-4">新增角色</h2>

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf

        <div class="mb-4 max-w-md">
            <label class="block text-sm font-medium mb-1">角色名称</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="例如：订单审核员" value="{{ old('name') }}">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-2">权限（按子系统分组）</label>
            @if($permissions->isEmpty())
                <p class="text-gray-400 text-sm">暂无权限点，请先在「权限管理」中创建</p>
            @else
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
                            <input type="checkbox" name="permissions[]" value="{{ $perm->id }}">
                            <code class="text-xs">{{ $perm->name }}</code>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach
            @endif
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">创建角色</button>
    </form>
</div>
@endsection
