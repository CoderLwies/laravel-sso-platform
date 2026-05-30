# SSO 平台 — 第一阶段：核心认证（MVP）实现计划

> **面向 AI 代理的工作者：** 按步骤逐步实现。步骤使用复选框（`- [ ]`）语法来跟踪进度。

**目标：** 用户能登录 SSO 平台，一个 Java 子系统能通过 OIDC 授权码流程完成登录认证

**架构：** Laravel Passport 作为 OAuth2 服务器，提供 OIDC 授权码流程。JWT（RSA 签名）作为无状态 Token。管理后台用 Blade + Livewire 实现。

**技术栈：** Laravel 13 + Passport 12.x + lcobucci/jwt + Blade + Livewire

---

### 任务 1：安装 Passport 并生成加密密钥

**文件：**
- 创建：无（使用 artisan 命令）
- 修改：`config/auth.php` — 添加 Passport API 认证守卫
- 修改：`app/Models/User.php` — 添加 HasApiTokens trait

- [ ] **步骤 1：安装 Passport 包**

```bash
composer require laravel/passport
```

预期：安装完成无报错

- [ ] **步骤 2：运行 Passport 迁移和安装**

```bash
php artisan migrate
php artisan passport:install
```

预期：生成 Passport 相关表，并输出加密密钥（2 个 Client 和 2 个密钥文件）

- [ ] **步骤 3：配置 Auth 守卫**

修改 `config/auth.php`，在 guards 中追加 `api` 守卫：

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],
    'api' => [
        'driver' => 'passport',
        'provider' => 'users',
    ],
],
```

- [ ] **步骤 4：添加 HasApiTokens 到 User 模型**

修改 `app/Models/User.php`：

```php
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    // ...
}
```

- [ ] **步骤 5：配置 Passport 路由和 Token 过期时间**

在 `config/auth.php` 之后，创建 `config/passport.php`：

```php
<?php

return [
    'token_expire_in' => env('PASSPORT_TOKEN_EXPIRE', 1),     // Access Token 1 小时
    'refresh_token_expire_in' => env('PASSPORT_REFRESH_EXPIRE', 24),  // Refresh Token 24 小时
    'personal_access_token_expire_in' => env('PASSPORT_PERSONAL_EXPIRE', 24),
];
```

在 `AppServiceProvider.php` 的 `boot()` 中：

```php
use Laravel\Passport\Passport;

public function boot(): void
{
    Passport::loadKeysFrom(storage_path());
    Passport::hashClientSecrets();
    Passport::tokensExpireIn(now()->addHours(config('passport.token_expire_in')));
    Passport::refreshTokensExpireIn(now()->addHours(config('passport.refresh_token_expire_in')));
    Passport::personalAccessTokensExpireIn(now()->addHours(config('passport.personal_access_token_expire_in')));
}
```

- [ ] **步骤 6：添加 Passport 路由**

在 `bootstrap/app.php` 中注册 Passport 路由（Laravel 13 使用新的 bootstrap 架构）：

```php
use Laravel\Passport\Passport;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

对于 Passport 路由，在 `routes/web.php` 中加入：

```php
Passport::routes();
```

或者根据 Laravel 13 的引导方式调整。

- [ ] **步骤 7：运行测试验证安装**

```bash
php artisan route:list | grep passport
php artisan passport:keys --force
```

预期：看到 passport 相关路由和密钥生成成功

- [ ] **步骤 8：Commit**

```bash
git add -A
git commit -m "feat: 安装并配置 Laravel Passport 作为 OAuth2 服务器"
```

---

### 任务 2：创建 OauthClient 管理页面

**文件：**
- 创建：`app/Http/Controllers/Admin/ClientController.php`
- 创建：`app/Http/Requests/StoreClientRequest.php`
- 创建：`app/Livewire/ClientForm.php`
- 创建：`resources/views/admin/clients/index.blade.php`
- 创建：`resources/views/admin/clients/show.blade.php`
- 创建：`routes/admin.php`
- 创建：`resources/views/layouts/admin.blade.php`

- [ ] **步骤 1：安装 Livewire**

```bash
composer require livewire/livewire
```

预期：安装成功

- [ ] **步骤 2：创建管理后台布局**

`resources/views/layouts/admin.blade.php`：

```blade
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SSO 管理后台 - @yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between">
            <div class="flex items-center gap-6">
                <h1 class="font-bold text-lg">SSO 平台</h1>
                <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900">仪表盘</a>
                <a href="{{ route('admin.clients.index') }}" class="text-sm text-gray-600 hover:text-gray-900">子系统</a>
            </div>
            <div>
                <span class="text-sm text-gray-500">{{ auth()->user()->name }}</span>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>
</body>
</html>
```

- [ ] **步骤 3：创建管理后台路由**

`routes/admin.php`：

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ClientController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('clients', ClientController::class)->names('clients');
});
```

在 `bootstrap/app.php` 中注册：

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    // 添加
    then: function () {
        Route::middleware('web')->group(base_path('routes/admin.php'));
    },
)
```

- [ ] **步骤 4：创建 StoreClientRequest**

`app/Http/Requests/StoreClientRequest.php`：

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    public function authorize(): true
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'redirect_uri' => 'required|url',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => '请输入子系统名称',
            'redirect_uri.required' => '请输入回调地址',
            'redirect_uri.url' => '回调地址格式不正确',
        ];
    }
}
```

- [ ] **步骤 5：创建 ClientController**

`app/Http/Controllers/Admin/ClientController.php`：

```php
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use Laravel\Passport\Client;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::where('password_client', 0)
            ->where('personal_access_client', 0)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(StoreClientRequest $request)
    {
        $client = Client::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'secret' => Str::random(40),
            'provider' => null,
            'redirect' => $request->redirect_uri,
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
        ]);

        return redirect()->route('admin.clients.show', $client)
            ->with('success', '子系统注册成功');
    }

    public function show(Client $client)
    {
        return view('admin.clients.show', compact('client'));
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return redirect()->route('admin.clients.index')
            ->with('success', '子系统已移除');
    }
}
```

- [ ] **步骤 6：创建子系统列表视图**

`resources/views/admin/clients/index.blade.php`：

```blade
@extends('layouts.admin')

@section('title', '子系统管理')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">子系统管理</h2>
    <a href="{{ route('admin.clients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + 新增子系统
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<table class="w-full bg-white rounded shadow">
    <thead>
        <tr class="border-b bg-gray-50">
            <th class="text-left px-4 py-3">名称</th>
            <th class="text-left px-4 py-3">Client ID</th>
            <th class="text-left px-4 py-3">回调地址</th>
            <th class="text-left px-4 py-3">创建时间</th>
            <th class="text-left px-4 py-3">操作</th>
        </tr>
    </thead>
    <tbody>
        @foreach($clients as $client)
        <tr class="border-b hover:bg-gray-50">
            <td class="px-4 py-3">{{ $client->name }}</td>
            <td class="px-4 py-3 text-sm font-mono">{{ $client->id }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $client->redirect }}</td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ $client->created_at->format('Y-m-d H:i') }}</td>
            <td class="px-4 py-3">
                <a href="{{ route('admin.clients.show', $client) }}" class="text-blue-600 hover:underline text-sm">详情</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $clients->links() }}
@endsection
```

- [ ] **步骤 7：创建子系统详情视图**（含凭据显示）

`resources/views/admin/clients/show.blade.php`：

```blade
@extends('layouts.admin')

@section('title', '子系统详情')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.clients.index') }}" class="text-blue-600 hover:underline">&larr; 返回列表</a>
</div>

<div class="bg-white rounded shadow p-6">
    <h2 class="text-2xl font-bold mb-4">{{ $client->name }}</h2>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="space-y-4">
        <div>
            <label class="block text-sm text-gray-500 mb-1">Client ID</label>
            <code class="bg-gray-100 px-3 py-2 rounded block font-mono text-sm">{{ $client->id }}</code>
        </div>
        <div>
            <label class="block text-sm text-gray-500 mb-1">Client Secret</label>
            <code class="bg-gray-100 px-3 py-2 rounded block font-mono text-sm">{{ $client->secret }}</code>
            <p class="text-xs text-yellow-600 mt-1">⚠️ 请立即保存，关闭后将不再显示</p>
        </div>
        <div>
            <label class="block text-sm text-gray-500 mb-1">回调地址 (Redirect URI)</label>
            <code class="bg-gray-100 px-3 py-2 rounded block font-mono text-sm">{{ $client->redirect }}</code>
        </div>
    </div>

    <div class="mt-6 border-t pt-4">
        <h3 class="font-semibold mb-2">OIDC 配置信息</h3>
        <div class="bg-gray-50 p-4 rounded text-sm">
            <p>Issuer URI: <code class="font-mono">{{ url('/') }}</code></p>
            <p>Authorization Endpoint: <code class="font-mono">{{ url('/oauth/authorize') }}</code></p>
            <p>Token Endpoint: <code class="font-mono">{{ url('/oauth/token') }}</code></p>
            <p>UserInfo Endpoint: <code class="font-mono">{{ url('/oauth/userinfo') }}</code></p>
        </div>
    </div>

    <div class="mt-6 pt-4 border-t">
        <form action="{{ route('admin.clients.destroy', $client) }}" method="POST"
              onsubmit="return confirm('确定移除该子系统？所有已颁发的 Token 将失效。')">
            @csrf @method('DELETE')
            <button class="text-red-600 hover:underline text-sm">移除子系统</button>
        </form>
    </div>
</div>
@endsection
```

- [ ] **步骤 8：创建"新增子系统"视图**

`resources/views/admin/clients/create.blade.php`：

```blade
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
```

- [ ] **步骤 9：创建仪表盘视图**

`resources/views/admin/dashboard.blade.php`：

```blade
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
```

- [ ] **步骤 10：验证路由注册正确**

```bash
php artisan route:list | grep admin
```

预期：看到 admin.clients.* 路由

- [ ] **步骤 11：Commit**

```bash
git add -A
git commit -m "feat: 实现子系统 OAuth Client 注册管理页面"
```

---

### 任务 3：实现 SSO 登录页

**文件：**
- 创建：`resources/views/auth/login.blade.php`
- 修改：`routes/web.php` — 添加登录路由
- 创建：`app/Http/Controllers/AuthController.php`（登录相关）

- [ ] **步骤 1：创建登录页视图**

`resources/views/auth/login.blade.php`：

```blade
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SSO 统一登录</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-sm">
        <h1 class="text-2xl font-bold text-center mb-6">SSO 统一登录</h1>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">邮箱</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">密码</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-medium">
                登 录
            </button>
        </form>
    </div>
</body>
</html>
```

- [ ] **步骤 2：实现登录逻辑**

`app/Http/Controllers/AuthController.php`（基础版，仅处理登录表单提交）：

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // 更新最后登录时间
            Auth::user()->update(['last_login_at' => now()]);

            // 如果是 OAuth 授权请求，重定向回 authorize
            if ($request->session()->has('oauth_intent')) {
                return redirect($request->session()->pull('oauth_intent'));
            }

            return redirect()->intended('/admin');
        }

        return back()->withErrors(['email' => '邮箱或密码不正确']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
```

- [ ] **步骤 3：更新路由**

`routes/web.php`：

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('welcome');
});
```

- [ ] **步骤 4：测试登录页面可访问**

```bash
php artisan serve
# 访问 http://localhost:8000/login
```

预期：登录页正常显示

- [ ] **步骤 5：创建测试用户并登录验证**

```bash
php artisan tinker
>>> \App\Models\User::create(['name'=>'Admin','email'=>'admin@company.com','password'=>bcrypt('password')])
```

然后在浏览器中尝试登录 admin@company.com / password

- [ ] **步骤 6：Commit**

```bash
git add -A
git commit -m "feat: 实现 SSO 统一登录页"
```

---

### 任务 4：实现 OIDC 授权码流程

**文件：**
- 创建：`app/Http/Controllers/Api/V1/TokenController.php`
- 创建：`app/Http/Controllers/Api/V1/UserInfoController.php`
- 创建：`app/Services/TokenService.php`
- 修改：`routes/web.php` — 添加 OIDC 路由

- [ ] **步骤 1：创建 OIDC 路由**

在 `routes/web.php` 末尾添加：

```php
// OIDC 端点
Route::prefix('oauth')->group(function () {
    Route::get('/authorize', [App\Http\Controllers\Api\V1\AuthorizeController::class, 'authorize'])
        ->middleware('auth')
        ->name('oauth.authorize');

    Route::post('/token', [App\Http\Controllers\Api\V1\TokenController::class, 'issue'])
        ->name('oauth.token');

    Route::get('/userinfo', [App\Http\Controllers\Api\V1\UserInfoController::class, 'show'])
        ->middleware('auth:api')
        ->name('oauth.userinfo');

    Route::post('/introspect', [App\Http\Controllers\Api\V1\TokenController::class, 'introspect'])
        ->name('oauth.introspect');
});
```

- [ ] **步骤 2：创建 AuthorizeController（处理授权确认页面）**

`app/Http/Controllers/Api/V1/AuthorizeController.php`：

```php
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Passport\Client;
use Laravel\Passport\Token;
use Illuminate\Support\Str;

class AuthorizeController extends Controller
{
    public function authorize(Request $request)
    {
        $request->validate([
            'client_id' => 'required|string',
            'redirect_uri' => 'required|url',
            'response_type' => 'required|in:code',
            'scope' => 'nullable|string',
            'state' => 'nullable|string',
        ]);

        $client = Client::find($request->client_id);
        if (!$client || $client->revoked) {
            abort(400, '无效的客户端');
        }

        // 验证回调地址
        if (!in_array($request->redirect_uri, explode(',', $client->redirect))) {
            abort(400, '回调地址不匹配');
        }

        // 显示授权确认页（简单版：直接生成授权码）
        $authCode = Str::random(40);
        session(['oauth_auth_code_' . $authCode => [
            'client_id' => $client->id,
            'user_id' => auth()->id(),
            'redirect_uri' => $request->redirect_uri,
            'scopes' => $request->scope ?? '',
            'state' => $request->state,
            'created_at' => now(),
        ]]);

        $redirectUrl = $request->redirect_uri . '?code=' . $authCode . '&state=' . $request->state;
        return redirect($redirectUrl);
    }
}
```

- [ ] **步骤 3：创建 TokenService**

`app/Services/TokenService.php`：

```php
<?php

namespace App\Services;

use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Rsa\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Token\Plain;
use Illuminate\Support\Str;

class TokenService
{
    private Configuration $config;

    public function __construct()
    {
        $privateKey = InMemory::file(storage_path('oauth-private.key'));
        $publicKey = InMemory::file(storage_path('oauth-public.key'));

        $this->config = Configuration::forAsymmetricSigner(
            new Sha256(),
            $privateKey,
            $publicKey
        );
    }

    public function issueAccessToken(array $claims): string
    {
        $tokenBuilder = $this->config->builder();

        $tokenBuilder->issuedBy(config('app.url'))
            ->identifiedBy(Str::uuid()->toString())
            ->issuedAt(now())
            ->canOnlyBeUsedAfter(now())
            ->expiresAt(now()->addHour());

        foreach ($claims as $key => $value) {
            $tokenBuilder->withClaim($key, $value);
        }

        $token = $tokenBuilder->getToken($this->config->signer(), $this->config->signingKey());
        return $token->toString();
    }

    public function validateToken(string $jwt): ?array
    {
        try {
            $token = $this->config->parser()->parse($jwt);
            assert($token instanceof Plain);

            $validator = $this->config->validator();
            if (!$validator->validate($token, ...[])) {
                return null;
            }

            return $token->claims()->all();
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getPublicKey(): string
    {
        return file_get_contents(storage_path('oauth-public.key'));
    }
}
```

- [ ] **步骤 4：创建 TokenController**

`app/Http/Controllers/Api/V1/TokenController.php`：

```php
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TokenService;
use Illuminate\Http\Request;
use Laravel\Passport\Client;
use App\Models\User;

class TokenController extends Controller
{
    public function __construct(
        private TokenService $tokenService
    ) {}

    public function issue(Request $request)
    {
        $request->validate([
            'grant_type' => 'required|in:authorization_code',
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
            'code' => 'required|string',
            'redirect_uri' => 'required|url',
        ]);

        // 验证客户端凭据
        $client = Client::find($request->client_id);
        if (!$client || $client->secret !== $request->client_secret) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        // 验证授权码
        $authCodeKey = 'oauth_auth_code_' . $request->code;
        $authCodeData = session($authCodeKey);
        if (!$authCodeData) {
            return response()->json(['error' => 'invalid_grant'], 400);
        }

        session()->forget($authCodeKey);

        // 验证回调地址
        if ($authCodeData['redirect_uri'] !== $request->redirect_uri) {
            return response()->json(['error' => 'invalid_grant'], 400);
        }

        // 验证用户
        $user = User::find($authCodeData['user_id']);
        if (!$user) {
            return response()->json(['error' => 'invalid_user'], 400);
        }

        // 签发 JWT
        $accessToken = $this->tokenService->issueAccessToken([
            'sub' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'client_id' => $request->client_id,
        ]);

        // 签发 Refresh Token
        $refreshToken = bin2hex(random_bytes(32));

        return response()->json([
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => 3600,
        ]);
    }

    public function introspect(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
        ]);

        // 验证客户端
        $client = Client::find($request->client_id);
        if (!$client || $client->secret !== $request->client_secret) {
            return response()->json(['active' => false], 401);
        }

        $claims = $this->tokenService->validateToken($request->token);

        return response()->json([
            'active' => $claims !== null,
            'sub' => $claims['sub'] ?? null,
            'client_id' => $claims['client_id'] ?? null,
        ]);
    }
}
```

- [ ] **步骤 5：创建 UserInfoController**

`app/Http/Controllers/Api/V1/UserInfoController.php`：

```php
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TokenService;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function __construct(
        private TokenService $tokenService
    ) {}

    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'sub' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'updated_at' => $user->updated_at->toIso8601String(),
        ]);
    }
}
```

- [ ] **步骤 6：安装 lcobucci/jwt**

```bash
composer require lcobucci/jwt
```

- [ ] **步骤 7：创建 Feature 测试**

`tests/Feature/Api/AuthTest.php`：

```php
<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Laravel\Passport\Client;

class AuthTest extends TestCase
{
    private Client $client;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->client = Client::create([
            'user_id' => 1,
            'name' => '测试子系统',
            'secret' => 'test-secret-123',
            'redirect' => 'http://localhost:3000/auth/callback',
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
        ]);

        $this->user = User::factory()->create();
    }

    public function test_authorize_endpoint_redirects_when_authenticated()
    {
        $response = $this->actingAs($this->user)
            ->get('/oauth/authorize?' . http_build_query([
                'client_id' => $this->client->id,
                'redirect_uri' => 'http://localhost:3000/auth/callback',
                'response_type' => 'code',
                'state' => 'xyz123',
            ]));

        $response->assertRedirect();
        $this->assertStringContainsString('code=', $response->headers->get('Location'));
    }

    public function test_token_endpoint_exchanges_code_for_token()
    {
        // 先获取授权码
        $authResponse = $this->actingAs($this->user)
            ->get('/oauth/authorize?' . http_build_query([
                'client_id' => $this->client->id,
                'redirect_uri' => 'http://localhost:3000/auth/callback',
                'response_type' => 'code',
                'state' => 'xyz123',
            ]));

        $redirectUrl = $authResponse->headers->get('Location');
        parse_str(parse_url($redirectUrl, PHP_URL_QUERY), $params);
        $code = $params['code'];

        // 用授权码换 Token
        $response = $this->postJson('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => (string) $this->client->id,
            'client_secret' => 'test-secret-123',
            'code' => $code,
            'redirect_uri' => 'http://localhost:3000/auth/callback',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'access_token', 'refresh_token', 'token_type', 'expires_in'
            ]);
    }

    public function test_userinfo_returns_user_data()
    {
        // 先获取 Token
        $authResponse = $this->actingAs($this->user)
            ->get('/oauth/authorize?' . http_build_query([
                'client_id' => $this->client->id,
                'redirect_uri' => 'http://localhost:3000/auth/callback',
                'response_type' => 'code',
                'state' => 'xyz123',
            ]));

        $redirectUrl = $authResponse->headers->get('Location');
        parse_str(parse_url($redirectUrl, PHP_URL_QUERY), $params);

        $tokenResponse = $this->postJson('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => (string) $this->client->id,
            'client_secret' => 'test-secret-123',
            'code' => $params['code'],
            'redirect_uri' => 'http://localhost:3000/auth/callback',
        ]);

        $accessToken = $tokenResponse->json('access_token');

        // 调用 UserInfo
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->getJson('/oauth/userinfo');

        $response->assertOk()
            ->assertJson([
                'sub' => (string) $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ]);
    }

    public function test_introspect_validates_token()
    {
        // 获取 Token
        $authResponse = $this->actingAs($this->user)
            ->get('/oauth/authorize?' . http_build_query([
                'client_id' => $this->client->id,
                'redirect_uri' => 'http://localhost:3000/auth/callback',
                'response_type' => 'code',
                'state' => 'xyz123',
            ]));

        $redirectUrl = $authResponse->headers->get('Location');
        parse_str(parse_url($redirectUrl, PHP_URL_QUERY), $params);

        $tokenResponse = $this->postJson('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => (string) $this->client->id,
            'client_secret' => 'test-secret-123',
            'code' => $params['code'],
            'redirect_uri' => 'http://localhost:3000/auth/callback',
        ]);

        $accessToken = $tokenResponse->json('access_token');

        // 验证 Token
        $response = $this->postJson('/oauth/introspect', [
            'token' => $accessToken,
            'client_id' => (string) $this->client->id,
            'client_secret' => 'test-secret-123',
        ]);

        $response->assertOk()->assertJson(['active' => true]);
    }
}
```

- [ ] **步骤 8：运行测试**

```bash
php artisan test --filter AuthTest
```

预期：4 个测试全部通过（authorize, token, userinfo, introspect）

- [ ] **步骤 9：Commit**

```bash
git add -A
git commit -m "feat: 实现 OIDC 授权码流程（authorize → token → userinfo → introspect）"
```

---

### 任务 5：配置管理和环境变量

**文件：**
- 修改：`.env.example` — 添加 SSO 相关配置

- [ ] **步骤 1：更新 .env.example**

```env
# SSO 平台配置
SSO_ISSUER=http://localhost:8000
SSO_TOKEN_EXPIRE_HOURS=1
SSO_REFRESH_EXPIRE_HOURS=24

# Passport 密钥（生产环境务必更改）
PASSPORT_PRIVATE_KEY_PASSPHRASE=
```

- [ ] **步骤 2：编写 OIDC Discovery 端点**

在 `routes/web.php` 中添加：

```php
Route::get('/oauth/.well-known/openid-configuration', function () {
    return response()->json([
        'issuer' => config('app.url'),
        'authorization_endpoint' => url('/oauth/authorize'),
        'token_endpoint' => url('/oauth/token'),
        'userinfo_endpoint' => url('/oauth/userinfo'),
        'introspection_endpoint' => url('/oauth/introspect'),
        'jwks_uri' => url('/oauth/.well-known/jwks'),
        'response_types_supported' => ['code'],
        'grant_types_supported' => ['authorization_code', 'refresh_token'],
        'subject_types_supported' => ['public'],
        'id_token_signing_alg_values_supported' => ['RS256'],
        'token_endpoint_auth_methods_supported' => ['client_secret_post'],
    ]);
});

Route::get('/oauth/.well-known/jwks', function () {
    $publicKey = file_get_contents(storage_path('oauth-public.key'));
    $keyInfo = openssl_pkey_get_public($publicKey);
    $details = openssl_pkey_get_details($keyInfo);

    return response()->json([
        'keys' => [[
            'kty' => 'RSA',
            'alg' => 'RS256',
            'use' => 'sig',
            'n' => base64url_encode($details['rsa']['n']),
            'e' => base64url_encode($details['rsa']['e']),
        ]],
    ]);
});
```

（注：需要辅助函数 `base64url_encode`）

- [ ] **步骤 3：Commit**

```bash
git add -A
git commit -m "chore: 添加 SSO 环境配置和 OIDC Discovery 端点"
```

---

### 第一阶段交付检查清单

- [ ] Passport 安装配置完成
- [ ] 子系统 Client 注册管理页面可用
- [ ] SSO 登录页可用，能正常登录/退出
- [ ] OIDC 授权码流程可用（authorize → token → userinfo）
- [ ] Token 签发/验证测试全部通过
- [ ] OIDC Discovery 端点可访问

---

## 后续阶段概要

### 第二阶段：权限管理
- 集成 `spatie/laravel-permission`
- 角色 CRUD + 权限点管理 + 用户角色分配
- JWT claims 注入 roles + permissions
- Java/Go 子系统从 Token 读取权限

### 第三阶段：完善与运营
- Token 黑名单（Redis）
- 审计日志
- 管理员仪表盘
- 会话管理
- 密码策略
