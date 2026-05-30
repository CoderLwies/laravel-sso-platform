@extends('layouts.admin')

@section('title', '用户详情')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">&larr; 返回用户列表</a>
</div>

<div class="bg-white rounded shadow p-6">
    <h2 class="text-2xl font-bold mb-2">{{ $user->name }}</h2>
    <p class="text-gray-500 mb-6">{{ $user->email }}</p>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <h3 class="font-semibold mb-3">角色分配</h3>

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
</div>
@endsection
