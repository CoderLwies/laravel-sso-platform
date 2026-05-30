@extends('layouts.admin')

@section('title', '新增子系统')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}" class="text-blue-600 hover:underline">&larr; 返回列表</a>
</div>

<div class="bg-white rounded shadow p-6 max-w-lg">
    <h2 class="text-2xl font-bold mb-4">新增子系统</h2>

    <form action="{{ route('admin.clients.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">子系统名称</label>
            <input type="text" name="name" class="w-full border rounded px-3 py-2" placeholder="例如：订单管理系统" value="{{ old('name') }}">
            @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">回调地址 (Redirect URI)</label>
            <input type="url" name="redirect_uri" class="w-full border rounded px-3 py-2" placeholder="https://subsystem.example.com/auth/callback" value="{{ old('redirect_uri') }}">
            @error('redirect_uri') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            <p class="text-xs text-gray-400 mt-1">子系统登录成功后的回调地址</p>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">注册子系统</button>
    </form>
</div>
@endsection
