@extends('layouts.admin')

@section('title', '仪表盘')

@section('content')
<h2 class="text-2xl font-bold mb-6">仪表盘</h2>

<div class="grid grid-cols-4 gap-6 mb-8">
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
    <div class="bg-white rounded shadow p-6">
        <p class="text-gray-500 text-sm">活跃会话</p>
        <p class="text-3xl font-bold">{{ DB::table('sessions')->whereNotNull('user_id')->count() }}</p>
    </div>
</div>

<div class="bg-white rounded shadow p-6">
    <h3 class="font-semibold mb-4">最近审计日志</h3>
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="text-left px-3 py-2">时间</th>
                <th class="text-left px-3 py-2">用户</th>
                <th class="text-left px-3 py-2">操作</th>
                <th class="text-left px-3 py-2">描述</th>
            </tr>
        </thead>
        <tbody>
            @foreach(\App\Models\AuditLog::with('user')->latest()->take(10)->get() as $log)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-3 py-2 text-gray-500 text-xs">{{ $log->created_at->format('H:i:s') }}</td>
                <td class="px-3 py-2">{{ $log->user?->name ?? '系统' }}</td>
                <td class="px-3 py-2">
                    <span class="text-xs px-1.5 py-0.5 rounded
                        @switch($log->action)
                            @case('login') bg-green-100 text-green-800 @break
                            @case('token_issue') bg-blue-100 text-blue-800 @break
                            @case('role_change') bg-yellow-100 text-yellow-800 @break
                            @default bg-gray-100 text-gray-800
                        @endswitch
                    ">{{ $log->action }}</span>
                </td>
                <td class="px-3 py-2 text-gray-600">{{ $log->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
