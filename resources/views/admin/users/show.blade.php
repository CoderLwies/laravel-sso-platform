@extends('layouts.admin')

@section('title', '用户详情')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">&larr; 返回用户列表</a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded shadow p-6">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
            <p class="text-gray-500">{{ $user->email }}</p>
            <p class="text-xs text-gray-400 mt-1">
                创建于 {{ $user->created_at->format('Y-m-d H:i') }}
                · 最后登录 {{ $user->last_login_at?->diffForHumans() ?? '从未登录' }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.edit', $user) }}" class="bg-green-600 text-white px-3 py-1.5 rounded text-sm hover:bg-green-700">编辑资料</a>
            @if($user->id !== auth()->id())
            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                  onsubmit="return confirm('确定删除用户「{{ $user->name }}」？此操作不可恢复。')">
                @csrf @method('DELETE')
                <button class="bg-red-600 text-white px-3 py-1.5 rounded text-sm hover:bg-red-700">删除用户</button>
            </form>
            @endif
        </div>
    </div>

    <h3 class="font-semibold mb-3 border-t pt-4">角色分配</h3>

    <form action="{{ route('admin.users.assign-roles', $user) }}" method="POST">
        @csrf

        <div class="space-y-2 mb-4">
            @foreach($roles as $role)
            <label class="flex items-center gap-2">
                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                    {{ in_array($role->id, $userRoles) ? 'checked' : '' }}>
                <span>{{ $role->name }}</span>
                @if($role->name === 'super-admin')
                    <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded">系统</span>
                @endif
            </label>
            @endforeach
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">保存角色分配</button>
    </form>

    <div class="mt-6 border-t pt-4">
        <h3 class="font-semibold mb-2">权限摘要</h3>
        @php $allPerms = $user->getAllPermissions(); @endphp
        @if($allPerms->isEmpty())
            <p class="text-sm text-gray-400">该用户暂无直接权限（继承自角色）</p>
        @else
            <div class="flex flex-wrap gap-1">
                @foreach($allPerms as $perm)
                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-0.5 rounded font-mono">{{ $perm->name }}</span>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
