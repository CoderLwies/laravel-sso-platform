@extends('layouts.admin')

@section('title', '仪表盘')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl font-bold">仪表盘</h1>
    <p class="text-zinc-500 mt-1">系统运行状态概览</p>
</div>

{{-- 统计卡片 --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    {{-- 子系统 --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
            </div>
            <span class="text-xs font-medium text-zinc-400">总计</span>
        </div>
        <div class="text-3xl font-bold">{{ \Laravel\Passport\Client::count() }}</div>
        <div class="text-sm text-zinc-500 mt-1">已注册子系统</div>
    </div>

    {{-- 用户 --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
            </div>
            <span class="text-xs font-medium text-zinc-400">总计</span>
        </div>
        <div class="text-3xl font-bold">{{ \App\Models\User::count() }}</div>
        <div class="text-sm text-zinc-500 mt-1">注册用户</div>
    </div>

    {{-- 今日登录 --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-violet-50 dark:bg-violet-500/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-violet-600 dark:text-violet-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" /></svg>
            </div>
            <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400">今日</span>
        </div>
        <div class="text-3xl font-bold">{{ \App\Models\User::whereDate('last_login_at', today())->count() }}</div>
        <div class="text-sm text-zinc-500 mt-1">今日登录</div>
    </div>

    {{-- 活跃会话 --}}
    <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800 p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-lg bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" /></svg>
            </div>
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs font-medium text-zinc-400">在线</span>
            </span>
        </div>
        <div class="text-3xl font-bold">{{ DB::table('sessions')->whereNotNull('user_id')->count() }}</div>
        <div class="text-sm text-zinc-500 mt-1">活跃会话</div>
    </div>
</div>

{{-- 审计日志 --}}
<div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-800">
    <div class="px-5 py-4 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between">
        <div>
            <h2 class="font-semibold">最近审计日志</h2>
            <p class="text-sm text-zinc-500 mt-0.5">系统操作记录</p>
        </div>
        <a href="{{ route('admin.audit.index') }}" class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 font-medium">查看全部</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-200 dark:border-zinc-800">
                    <th class="text-left px-5 py-3 font-medium text-zinc-500">时间</th>
                    <th class="text-left px-5 py-3 font-medium text-zinc-500">用户</th>
                    <th class="text-left px-5 py-3 font-medium text-zinc-500">操作</th>
                    <th class="text-left px-5 py-3 font-medium text-zinc-500">描述</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\AuditLog::with('user')->latest()->take(10)->get() as $log)
                <tr class="border-b border-zinc-100 dark:border-zinc-800/50 hover:bg-zinc-50 dark:hover:bg-zinc-800/30 transition-colors">
                    <td class="px-5 py-3 text-zinc-500 text-xs">{{ $log->created_at->format('H:i:s') }}</td>
                    <td class="px-5 py-3">{{ $log->user?->name ?? '系统' }}</td>
                    <td class="px-5 py-3">
                        @php
                            $actionColor = match($log->action) {
                                'login' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400',
                                'token_issue' => 'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-400',
                                'role_change' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400',
                                default => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium {{ $actionColor }}">{{ $log->action }}</span>
                    </td>
                    <td class="px-5 py-3 text-zinc-600 dark:text-zinc-400">{{ $log->description }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-8 text-center text-zinc-400">暂无审计日志</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
