<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>授权确认 - SSO</title>
    @vite('resources/css/app.css')
    @fluxAppearance
</head>
<body class="bg-zinc-50 dark:bg-zinc-950 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <flux:card class="p-6">
            <div class="text-center mb-6">
                <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-500/20 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                </div>
                <flux:heading size="lg">授权请求</flux:heading>
                <flux:text class="mt-2" variant="subtle">
                    <strong>{{ $client->name }}</strong> 请求访问您的账号
                </flux:text>
            </div>

            <div class="bg-zinc-50 dark:bg-zinc-800 rounded-lg p-4 mb-6">
                <flux:text size="sm" class="font-medium mb-2">该应用将获得以下权限：</flux:text>
                <ul class="space-y-2">
                    <li class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-400">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        查看您的基本信息（姓名、邮箱）
                    </li>
                    <li class="flex items-center gap-2 text-sm text-zinc-600 dark:text-zinc-400">
                        <svg class="w-4 h-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                        查看您的角色和权限信息
                    </li>
                </ul>
            </div>

            <form method="POST" action="{{ route('oauth.approve') }}">
                @csrf
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="redirect_uri" value="{{ $redirectUri }}">
                <input type="hidden" name="state" value="{{ $state }}">
                <input type="hidden" name="scope" value="{{ implode(' ', $scopes) }}">

                <div class="flex gap-3">
                    <a href="{{ $redirectUri . (str_contains($redirectUri, '?') ? '&' : '?') . 'error=access_denied&state=' . ($state ?? '') }}" class="flex-1">
                        <flux:button variant="filled" class="w-full">取消</flux:button>
                    </a>
                    <flux:button type="submit" variant="primary" class="flex-1">允许访问</flux:button>
                </div>
            </form>

            <flux:text size="xs" variant="subtle" class="text-center mt-4">
                授权后 24 小时内该应用无需再次确认
            </flux:text>
        </flux:card>
    </div>
    @fluxScripts
</body>
</html>
