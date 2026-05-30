@extends('layouts.admin')

@section('title', '仪表盘')

@section('content')
<h2 class="text-2xl font-bold mb-6">仪表盘</h2>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">已注册子系统</p>
        <p class="text-3xl font-bold">{{ \Laravel\Passport\Client::where('password_client', 0)->where('personal_access_client', 0)->count() }}</p>
    </div>
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">注册用户</p>
        <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
    </div>
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">今日登录</p>
        <p class="text-3xl font-bold">{{ \App\Models\User::whereDate('last_login_at', today())->count() }}</p>
    </div>
</div>
@endsection
