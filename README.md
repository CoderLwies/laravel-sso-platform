# SSO 统一身份认证平台

基于 Laravel 13 构建的企业级单点登录（SSO）平台，支持 OAuth2/OpenID Connect 协议，提供统一的用户认证和授权管理。

## 功能特性

### 核心协议
- **OAuth 2.0** — 支持 Authorization Code 授权模式
- **OpenID Connect** — 完整的 OIDC Discovery、UserInfo 端点
- **JWT Token** — RS256 非对称签名
- **Refresh Token** — 支持 Token 刷新，7 天有效期
- **JWKS 端点** — 公钥自动暴露，支持客户端验签

### 管理后台
- **仪表盘** — 系统运行状态概览（子系统数、用户数、今日登录、活跃会话）
- **子系统管理** — 注册/编辑/删除 OAuth 客户端，支持 Secret 轮换
- **用户管理** — 用户 CRUD、角色分配、批量删除、数据导出
- **角色管理** — 角色 CRUD、权限分配、按子系统分组
- **权限管理** — 权限点 CRUD、按子系统分组
- **Scope 管理** — OAuth Scope 定义和管理
- **子系统角色映射** — 为不同子系统配置可用角色
- **会话管理** — 查看/强制下线活跃会话
- **审计日志** — 全操作审计记录，支持筛选和 CSV 导出

### 安全特性
- **RBAC 权限控制** — 基于 Spatie Permission 的角色权限体系
- **登录速率限制** — 每分钟最多 5 次尝试
- **CSRF 防护** — OAuth 端点自动排除
- **客户端认证** — Token 内省和撤销需要 Client 认证
- **CSV 注入防护** — 导出数据自动转义
- **Token 黑名单** — 支持单个 Token 和用户级撤销

### 用户体验
- **响应式布局** — 支持移动端访问
- **暗色模式** — 自动跟随系统偏好
- **搜索过滤** — 列表页支持实时搜索
- **确认弹窗** — 危险操作二次确认
- **Loading 状态** — 表单提交时显示加载指示
- **Toast 通知** — 操作结果即时反馈

## 技术栈

| 组件 | 版本 |
|------|------|
| PHP | 8.4 |
| Laravel | 13 |
| Livewire | 4 |
| Flux UI | 2 |
| Tailwind CSS | 4 |
| Laravel Passport | 13 |
| Spatie Permission | 7 |
| Pest | 4 |

## 安装

### 环境要求

- PHP >= 8.4
- Composer
- Node.js >= 18
- SQLite / MySQL / PostgreSQL

### 安装步骤

```bash
# 克隆项目
git clone <repository-url>
cd laravel-sso-platform

# 安装依赖
composer install
npm install

# 环境配置
cp .env.example .env
php artisan key:generate

# 配置数据库（默认 SQLite）
touch database/database.sqlite

# 运行迁移和种子数据
php artisan migrate --seed

# 生成 OAuth 密钥
php artisan passport:keys

# 构建前端资源
npm run build

# 启动开发服务器
composer run dev
```

### 默认账号

| 字段 | 值 |
|------|-----|
| 邮箱 | `test@example.com` |
| 密码 | `password` |

> 首次登录后请立即修改密码

## 配置

### 数据库配置

在 `.env` 文件中配置数据库连接：

```env
# SQLite（默认）
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite

# MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sso
DB_USERNAME=root
DB_PASSWORD=

# PostgreSQL
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sso
DB_USERNAME=root
DB_PASSWORD=
```

### OAuth 配置

```env
# Token 有效期（秒）
PASSPORT_PERSONAL_ACCESS_CLIENT_ID=
PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET=

# 应用 URL
APP_URL=http://localhost:8000
```

### Session 配置

```env
# 生产环境务必设置为 true
SESSION_SECURE_COOKIE=true
SESSION_LIFETIME=120
```

## 使用指南

### 注册子系统

1. 登录管理后台
2. 进入「子系统管理」
3. 点击「新增子系统」
4. 填写名称和回调地址
5. 保存并记录 Client ID 和 Client Secret

### 集成子系统

#### PHP 示例

```php
// 1. 重定向到授权页面
$authUrl = config('app.url') . '/oauth/authorize?' . http_build_query([
    'client_id' => $clientId,
    'redirect_uri' => $redirectUri,
    'response_type' => 'code',
    'scope' => 'profile email',
    'state' => $state,
]);

// 2. 用授权码换取 Token
$response = Http::post(config('app.url') . '/oauth/token', [
    'grant_type' => 'authorization_code',
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'code' => $code,
    'redirect_uri' => $redirectUri,
]);

$accessToken = $response->json('access_token');
$refreshToken = $response->json('refresh_token');

// 3. 获取用户信息
$userInfo = Http::withToken($accessToken)
    ->get(config('app.url') . '/oauth/userinfo')
    ->json();

// 4. 刷新 Token
$response = Http::post(config('app.url') . '/oauth/token', [
    'grant_type' => 'refresh_token',
    'client_id' => $clientId,
    'client_secret' => $clientSecret,
    'refresh_token' => $refreshToken,
]);
```

#### JavaScript 示例

```javascript
// 1. 重定向到授权页面
const authUrl = `${APP_URL}/oauth/authorize?${new URLSearchParams({
    client_id: clientId,
    redirect_uri: redirectUri,
    response_type: 'code',
    scope: 'profile email',
    state: state,
})}`;
window.location.href = authUrl;

// 2. 用授权码换取 Token
const response = await fetch(`${APP_URL}/oauth/token`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        grant_type: 'authorization_code',
        client_id: clientId,
        client_secret: clientSecret,
        code: code,
        redirect_uri: redirectUri,
    }),
});
const { access_token, refresh_token } = await response.json();

// 3. 获取用户信息
const userInfo = await fetch(`${APP_URL}/oauth/userinfo`, {
    headers: { Authorization: `Bearer ${access_token}` },
}).then(r => r.json());
```

## API 端点

### OIDC Discovery

```
GET /.well-known/openid-configuration
GET /.well-known/jwks.json
```

### OAuth 2.0

| 端点 | 方法 | 描述 |
|------|------|------|
| `/oauth/authorize` | GET | 授权页面（需要登录） |
| `/oauth/authorize` | POST | 确认授权 |
| `/oauth/token` | POST | 获取 Token |
| `/oauth/userinfo` | GET | 获取用户信息 |
| `/oauth/introspect` | POST | Token 内省 |
| `/oauth/revoke` | POST | 撤销 Token |

### 管理后台

| 路径 | 描述 |
|------|------|
| `/admin` | 仪表盘 |
| `/admin/clients` | 子系统管理 |
| `/admin/users` | 用户管理 |
| `/admin/roles` | 角色管理 |
| `/admin/permissions` | 权限管理 |
| `/admin/scopes` | Scope 管理 |
| `/admin/subsystem-roles` | 子系统角色映射 |
| `/admin/sessions` | 会话管理 |
| `/admin/audit` | 审计日志 |
| `/profile` | 个人资料 |

## 测试

```bash
# 运行所有测试
php artisan test

# 运行特定测试
php artisan test --filter=UserManagementTest

# 运行测试并生成覆盖率报告
php artisan test --coverage
```

## 项目结构

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          # 管理后台控制器
│   │   │   └── Api/V1/         # OAuth API 控制器
│   │   └── Requests/           # 表单请求验证
│   ├── Models/                 # Eloquent 模型
│   ├── Rules/                  # 验证规则
│   └── Services/               # 业务逻辑服务
├── database/
│   ├── factories/              # 模型工厂
│   ├── migrations/             # 数据库迁移
│   └── seeders/                # 种子数据
├── resources/
│   └── views/
│       ├── admin/              # 管理后台视图
│       ├── auth/               # 认证视图
│       ├── errors/             # 错误页面
│       ├── layouts/            # 布局模板
│       ├── oauth/              # OAuth 视图
│       └── profile/            # 个人资料视图
├── routes/
│   ├── admin.php               # 管理后台路由
│   ├── api.php                 # API 路由
│   └── web.php                 # Web 路由
└── tests/                      # 测试文件
```

## 贡献

欢迎提交 Issue 和 Pull Request。

## 许可证

本项目基于 [MIT 许可证](https://opensource.org/licenses/MIT) 开源。
