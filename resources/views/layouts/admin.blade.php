<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SSO 管理后台 - @yield('title')</title>
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between">
            <div class="flex items-center gap-6">
                <h1 class="font-bold text-lg">SSO 平台</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">仪表盘</a>
                <a href="{{ route('admin.clients.index') }}" class="text-sm text-gray-600 hover:text-gray-900">子系统</a>
                <a href="{{ route('admin.roles.index') }}" class="text-sm text-gray-600 hover:text-gray-900">角色</a>
                <a href="{{ route('admin.permissions.index') }}" class="text-sm text-gray-600 hover:text-gray-900">权限</a>
                <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-600 hover:text-gray-900">用户</a>
                <a href="{{ route('admin.sessions.index') }}" class="text-sm text-gray-600 hover:text-gray-900">会话</a>
                <a href="{{ route('admin.audit.index') }}" class="text-sm text-gray-600 hover:text-gray-900">审计</a>
            </div>
            <div>
                <span class="text-sm text-gray-500">{{ auth()->user()->name ?? '' }}</span>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>
    @livewireScripts
</body>
</html>
