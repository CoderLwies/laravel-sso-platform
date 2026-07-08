# SSO 统一认证平台设计文档

> **版本：** v1.0
> **日期：** 2026-05-31
> **状态：** 设计稿

---

## 1. 概述

构建一个基于 OIDC 协议的企业级 SSO 单点登录平台，使用 Laravel 开发。公司所有员工通过此平台统一登录，再跳转到各个子系统（Java / Go），所有权限由平台统一进行 RBAC 管理。

### 1.1 核心目标

- 统一认证：一个账号、一次登录、访问所有子系统
- 统一权限：平台集中管理角色和权限点，子系统从 Token 中获取
- 语言无关：支持 Java、Go 等多种技术栈子系统接入
- 易于扩展：新增子系统只需 5 分钟配置

### 1.2 技术选型

| 组件 | 技术 | 说明 |
|------|------|------|
| SSO 平台后端 | Laravel 13 (PHP 8.3) | 认证服务器 + 管理后台 |
| OAuth 2.0 服务器 | Laravel Passport | 授权码模式 |
| JWT | lcobucci/jwt | 无状态 Token |
| RBAC | spatie/laravel-permission | 角色权限管理 |
| 管理后台 UI | Laravel Blade + Livewire | 轻量、无需 SPA 构建 |
| 数据库 | MySQL | 用户 + 权限 + OAuth Client |
| Java 子系统 | Spring Boot 3.x | OIDC Client |
| Go 子系统 | go-oidc + oauth2 | OIDC Client |

---

## 2. 架构设计

### 2.1 整体架构

```
                       ┌───────────────────────────────────┐
                       │        Laravel SSO 平台            │
                       │  ┌──────────┐  ┌──────────────┐  │
     用户 ───► 浏览器 ──►│ OIDC      │  │ RBAC 权限    │  │
                       │  │ Provider │  │ 管理后台      │  │
                       │  └────┬─────┘  └──────┬───────┘  │
                       │  ┌────┴─────┐  ┌──────┴───────┐  │
                       │  │ Token    │  │ UserInfo +   │  │
                       │  │ Service   │  │ Permission   │  │
                       │  └──────────┘  └──────────────┘  │
                       └────────┬──────────────────────────┘
                                │
            ┌───────────────────┼─────────────────────┐
            │                   │                     │
     ┌──────┴──────┐    ┌──────┴──────┐    ┌────────┴────────┐
     │ Java 子系统  │    │ Go 子系统    │    │ 未来更多子系统   │
     │(Spring OIDC) │    │(OIDC Client)│    │ (OIDC Client)  │
     └─────────────┘    └─────────────┘    └─────────────────┘
```

### 2.2 OIDC 协议流程

```
用户浏览器               子系统                  Laravel SSO
    │                     │                        │
    │ ① 访问子系统         │                        │
    │────────────────────►│                        │
    │                     │ ② 未登录 → 302 跳转      │
    │◄────────────────────│                        │
    │                     │                        │
    │ ③ 重定向到登录页     │                        │
    │────────────────────────────────────────────►│
    │ ④ 输入用户名密码     │                        │
    │                     │                        │
    │ ⑤ 授权码回调         │                        │
    │◄────────────────────────────────────────────│
    │                     │                        │
    │ ⑥ 跟随 302 回子系统   │                        │
    │────────────────────►│                        │
    │                     │ ⑦ 后端用授权码+secret   │
    │                     │   换 Token              │
    │                     │──────────────────────►│
    │                     │◄──── JWT ─────────────│
    │ ⑧ 展示内容          │                        │
    │◄────────────────────│                        │
```

### 2.3 JWT Token 结构

```json
{
  "iss": "https://sso.yourcompany.com",
  "sub": "user-uuid-123",
  "aud": ["java-subsystem", "go-subsystem"],
  "exp": 1718000000,
  "iat": 1717996400,
  "client_id": "java-subsystem",
  "name": "张三",
  "email": "zhangsan@company.com",
  "roles": [
    { "subsystem": "java-subsystem", "role": "订单审核员" }
  ],
  "permissions": [
    "order:read", "order:approve",
    "refund:handle", "report:view"
  ]
}
```

子系统用公钥本地验签，无需额外请求。

---

## 3. 数据库设计

### 3.1 ER 模型

```
users: id, name, email, password, avatar, is_active, last_login_at

oauth_clients: id, client_id(唯一), client_secret, name,
               redirect_uris(json), grant_types(json), allowed_scopes(json)

oauth_tokens: id, client_id, user_id, access_token, refresh_token,
              scopes, expires_at, created_at

roles: id, name(唯一), display_name, description, is_system(bool)

permissions: id, name(唯一), display_name, description, resource(子系统标识)

role_user: role_id, user_id
role_permission: role_id, permission_id
sub_system_roles: subsystem(string), role_id
```

### 3.2 核心说明

| 表 | 说明 |
|----|------|
| oauth_clients | 每个子系统注册为一个 OAuth Client |
| oauth_tokens | JWT 签发记录（可选项，JWT 无状态时只需记录黑名单） |
| roles | 可配置角色，is_system=true 的角色不可删除（如"超级管理员"） |
| permissions | 权限点，由子系统的管理员在后台创建 |
| sub_system_roles | 角色与子系统的关联，决定该角色在哪个子系统生效 |

---

## 4. API 设计

### 4.1 OIDC 认证端点

| 方法 | 端点 | 说明 | 认证 |
|------|------|------|------|
| GET | `/oauth/authorize` | 用户授权入口 | 无 |
| POST | `/oauth/token` | 授权码换 Token | client_secret |
| GET | `/oauth/userinfo` | 获取用户信息+权限 | Bearer Token |
| POST | `/oauth/introspect` | Token 校验 | client_secret |
| GET | `/oauth/.well-known/openid-configuration` | OIDC 发现文档 | 无 |
| POST | `/oauth/logout` | 退出登录 | Bearer Token |

### 4.2 管理后台端点

| 方法 | 端点 | 说明 |
|------|------|------|
| CRUD | `/admin/clients` | 子系统 OAuth Client 管理 |
| CRUD | `/admin/roles` | 角色管理 |
| CRUD | `/admin/permissions` | 权限点管理 |
| GET/POST | `/admin/users` | 用户列表/创建 |
| POST | `/admin/users/{id}/roles` | 为用户分配角色 |
| GET | `/admin/dashboard` | 概览仪表盘 |

---

## 5. 子系统对接

### 5.1 Java Spring Boot

```yaml
spring:
  security:
    oauth2:
      client:
        registration:
          sso-platform:
            client-id: ${SSO_CLIENT_ID}
            client-secret: ${SSO_CLIENT_SECRET}
            authorization-grant-type: authorization_code
            redirect-uri: "{baseUrl}/login/oauth2/code/sso-platform"
            scope: openid, profile, roles
        provider:
          sso-platform:
            issuer-uri: https://sso.yourcompany.com
```

```java
@PreAuthorize("hasAuthority('order:read')")
@GetMapping("/orders")
public List<Order> getOrders() { ... }
```

### 5.2 Go

```go
provider, _ := oidc.NewProvider(ctx, "https://sso.yourcompany.com")
config := oauth2.Config{
    ClientID:     os.Getenv("SSO_CLIENT_ID"),
    ClientSecret: os.Getenv("SSO_CLIENT_SECRET"),
    Endpoint:     provider.Endpoint(),
    RedirectURL:  "https://go-subsystem/auth/callback",
    Scopes:       []string{oidc.ScopeOpenID, "profile", "roles"},
}
verifier := provider.Verifier(&oidc.Config{ClientID: "go-subsystem-client-id"})
idToken, err := verifier.Verify(ctx, rawToken)
```

### 5.3 新增子系统流程

1. 后台 → 新增子系统 → 填写名称、回调 URL → 生成 `client_id` + `client_secret`
2. 子系统配置 OIDC issuer 和凭据 → 重启服务 → 接入完成

---

## 6. 安全设计

| 维度 | 措施 |
|------|------|
| Token 安全 | JWT 用 RSA 签名，子系统共享公钥验签 |
| 密钥安全 | client_secret 加密存储，子系统通过环境变量配置 |
| CSRF | 登录页面使用 Laravel CSRF Token |
| Session 管理 | SSO 平台的登录会话使用 `database` 驱动 |
| Token 撤销 | 维护 JWT 黑名单（Redis），支持主动注销 |
| 密码策略 | Bcrypt 加密，支持密码强度校验 |
| 审计日志 | 记录登录、Token 颁发、权限变更操作 |

---

## 7. 项目结构（完整）

```
sso-platform/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/V1/
│   │   │   │   ├── AuthController.php          # OIDC 认证入口
│   │   │   │   ├── TokenController.php         # Token 颁发/刷新/校验
│   │   │   │   └── UserInfoController.php      # 用户信息+权限查询
│   │   │   └── Admin/
│   │   │       ├── ClientController.php        # 子系统 Client CRUD
│   │   │       ├── RoleController.php          # 角色管理 CRUD
│   │   │       ├── PermissionController.php    # 权限点 CRUD
│   │   │       ├── UserController.php          # 用户管理 CRUD
│   │   │       └── DashboardController.php     # 仪表盘统计
│   │   ├── Middleware/
│   │   │   ├── OAuthClientAuth.php             # 验证 client_id + client_secret
│   │   │   └── AdminAuth.php                   # 管理后台鉴权
│   │   └── Requests/
│   │       ├── StoreClientRequest.php          # 创建 Client 校验
│   │       ├── StoreRoleRequest.php            # 创建角色校验
│   │       └── AssignRoleRequest.php           # 分配角色校验
│   │
│   ├── Models/
│   │   ├── User.php                           # 用户（继承 Authenticatable）
│   │   ├── OauthClient.php                    # 子系统注册信息
│   │   ├── OauthToken.php                     # Token 记录（可选）
│   │   ├── Role.php                           # 角色（spatie/laravel-permission）
│   │   └── Permission.php                     # 权限点
│   │
│   ├── Services/
│   │   ├── OidcService.php                    # OIDC 核心：授权码生成/验证
│   │   ├── TokenService.php                   # JWT 签发/验签/刷新/黑名单
│   │   └── PermissionService.php              # RBAC 查询组装
│   │
│   ├── Livewire/                              # 管理后台交互组件
│   │   ├── ClientForm.php                     # 新增/编辑子系统表单
│   │   ├── RoleManager.php                    # 角色列表 + 权限勾选树
│   │   ├── UserRoleAssigner.php              # 用户角色分配面板
│   │   └── PermissionTree.php                 # 权限点树形选择器
│   │
│   └── Exceptions/
│       ├── InvalidClientException.php
│       └── UnauthorizedClientException.php
│
├── config/
│   ├── passport.php                   # Passport 配置
│   ├── permission.php                 # spatie/laravel-permission 配置
│   └── sso.php                        # 自定义 SSO 配置（Token 过期时间等）
│
├── database/
│   ├── migrations/
│   │   ├── xxxx_create_oauth_clients_table.php
│   │   ├── xxxx_create_oauth_tokens_table.php
│   │   ├── xxxx_create_permission_tables.php   # spatie 自带
│   │   └── xxxx_create_sub_system_roles_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── RoleSeeder.php                      # 预置超级管理员角色
│       └── AdminUserSeeder.php                 # 初始管理员账号
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── guest.blade.php                 # 未登录布局
│   │   │   └── admin.blade.php                 # 管理后台布局
│   │   ├── auth/
│   │   │   ├── login.blade.php                 # SSO 登录页
│   │   │   ├── authorize.blade.php             # OAuth 授权确认页
│   │   │   └── logout.blade.php                # 退出确认页
│   │   └── admin/
│   │       ├── dashboard.blade.php             # 仪表盘
│   │       ├── clients/
│   │       │   ├── index.blade.php             # 子系统列表
│   │       │   └── show.blade.php              # 子系统详情（含凭据显示）
│   │       ├── roles/
│   │       │   ├── index.blade.php
│   │       │   └── edit.blade.php              # 编辑角色含权限勾选
│   │       ├── permissions/
│   │       │   └── index.blade.php             # 权限点管理
│   │       └── users/
│   │           ├── index.blade.php             # 用户列表
│   │           └── show.blade.php              # 用户详情含角色分配
│   └── css/
│       └── app.css                             # Tailwind 样式
│
├── routes/
│   ├── oauth.php                   # OIDC 端点路由
│   ├── admin.php                   # 管理后台路由
│   └── web.php                     # 仅保留欢迎页/健康检查
│
├── tests/
│   ├── Feature/
│   │   ├── Api/
│   │   │   ├── AuthTest.php        # OIDC 认证流程测试
│   │   │   ├── TokenTest.php       # Token 颁发/刷新测试
│   │   │   └── UserInfoTest.php    # 用户信息查询测试
│   │   └── Admin/
│   │       ├── ClientManagementTest.php
│   │       ├── RoleManagementTest.php
│   │       └── UserManagementTest.php
│   └── Unit/
│       ├── Services/
│       │   ├── OidcServiceTest.php
│       │   ├── TokenServiceTest.php
│       │   └── PermissionServiceTest.php
│       └── Models/
│           ├── OauthClientTest.php
│           └── RoleTest.php
│
├── docs/design/                  # 设计文档
├── .env.example                  # SSO 专用环境变量模板
├── composer.json
├── package.json
└── vite.config.js
```

### 关键分层说明

| 层 | 职责 | 说明 |
|----|------|------|
| **Controllers** | 请求处理 | Api/V1 对外暴露 OIDC 端点；Admin 管理后台 |
| **Services** | 业务逻辑 | 不依赖 HTTP 上下文，可单元测试 |
| **Livewire** | 管理后台交互 | 每个组件 = 一个页面功能块 + 对应的 Blade 视图 |
| **Models** | 数据层 | Eloquent Model，Passport 会自动创建部分 Model |
| **Middleware** | 请求过滤 | client_secret 验证、管理后台权限拦截 |
| **Tests** | 测试 | Feature 测 API 流程，Unit 测 Service 逻辑 |

---

## 8. 实施阶段规划

考虑到项目体量，建议分 **3 个阶段** 迭代交付：

### 第一阶段：核心认证（MVP）
**目标：** 用户能登录 SSO，子系统能接入验证身份

- 安装配置 Laravel Passport
- 完成 OAuth Client 注册/管理功能
- 实现 OIDC 授权码流程（authorize → token → userinfo）
- 实现 JWT 签发和 RSA 签名
- 完成 SSO 登录页（Blade）
- 一个 Java 子系统对接验证

**交付物：** 一个子系统跑通完整 SSO 登录流程

### 第二阶段：权限管理
**目标：** 权限集中管理，子系统从 Token 中获取权限

- 集成 spatie/laravel-permission
- 完成角色 CRUD 管理界面
- 完成权限点管理界面
- 用户↔角色分配界面
- JWT claims 中注入 roles + permissions
- Java + Go 子系统从 Token 中读取权限并鉴权
- 子系统关联配置

**交付物：** RBAC 权限系统上线，两个子系统按权限控制

### 第三阶段：完善与运营
**目标：** 生产级完善

- Token 黑名单/撤销机制
- 审计日志（登录、Token 颁发、权限变更）
- 管理员仪表盘（在线用户、接入子系统概览）
- 会话管理（查看活跃会话、强制下线）
- 密码策略配置
- 管理员操作日志
```
