@extends('layouts.admin')

@section('title', '新增用户')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">&larr; 返回用户列表</a>
</div>

<div class="bg-white rounded shadow p-6 max-w-lg">
    <h2 class="text-2xl font-bold mb-4">新增用户</h2>

    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">姓名</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" value="{{ old('name') }}" required>
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">邮箱</label>
            <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ old('email') }}" required>
            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">密码</label>
            <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
            <p class="text-xs text-gray-400 mt-1">至少 8 位，包含大小写字母和数字</p>
            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">创建用户</button>
    </form>
</div>
@endsection
