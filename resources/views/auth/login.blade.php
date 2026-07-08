<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SSO 统一登录</title>
    @vite('resources/css/app.css')
    @fluxAppearance
</head>
<body class="bg-zinc-50 dark:bg-zinc-950 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-sm">
        <flux:card class="p-6">
            <div class="text-center mb-6">
                <flux:heading size="xl">SSO 统一登录</flux:heading>
                <flux:text class="mt-1" variant="subtle">请使用您的账号登录</flux:text>
            </div>

            @if($errors->any())
                <flux:callout icon="exclamation-triangle" color="red" class="mb-4">
                    {{ $errors->first() }}
                </flux:callout>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <flux:field class="mb-4">
                    <flux:label>邮箱</flux:label>
                    <flux:input type="email" name="email" value="{{ old('email') }}" required autofocus />
                </flux:field>

                <flux:field class="mb-6">
                    <flux:label>密码</flux:label>
                    <flux:input type="password" name="password" required />
                </flux:field>

                <flux:button type="submit" variant="primary" class="w-full">
                    登 录
                </flux:button>
            </form>
        </flux:card>
    </div>
    @fluxScripts
</body>
</html>
