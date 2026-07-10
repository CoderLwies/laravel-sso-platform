# API 接口文档

> SSO 统一身份认证平台 OAuth2/OIDC 接口规范

---

## 目录

- [概述](#概述)
- [OIDC Discovery](#oidc-discovery)
- [授权端点](#授权端点)
- [Token 端点](#token-端点)
- [UserInfo 端点](#userinfo-端点)
- [Token 内省](#token-内省)
- [Token 撤销](#token-撤销)
- [JWKS 端点](#jwks-端点)
- [错误码](#错误码)

---

## 概述

### 基础信息

| 项目 | 值 |
|------|-----|
| 协议 | OAuth 2.0 / OpenID Connect |
| 授权模式 | Authorization Code |
| Token 格式 | JWT (RS256) |
| Token 有效期 | Access Token: 1 小时, Refresh Token: 7 天 |

### 请求头

所有 POST 请求需要：

```http
Content-Type: application/x-www-form-urlencoded
```

或

```http
Content-Type: application/json
```

---

## OIDC Discovery

获取 OpenID Connect 配置信息。

### 请求

```http
GET /.well-known/openid-configuration
```

### 响应

```json
{
    "issuer": "http://localhost:8000",
    "authorization_endpoint": "http://localhost:8000/oauth/authorize",
    "token_endpoint": "http://localhost:8000/oauth/token",
    "userinfo_endpoint": "http://localhost:8000/oauth/userinfo",
    "introspection_endpoint": "http://localhost:8000/oauth/introspect",
    "jwks_uri": "http://localhost:8000/.well-known/jwks.json",
    "response_types_supported": ["code"],
    "grant_types_supported": ["authorization_code", "refresh_token"],
    "subject_types_supported": ["public"],
    "id_token_signing_alg_values_supported": ["RS256"],
    "token_endpoint_auth_methods_supported": ["client_secret_post"],
    "claims_supported": ["sub", "name", "email"]
}
```

---

## 授权端点

### 1. 显示授权页面

引导用户登录并授权。

#### 请求

```http
GET /oauth/authorize?client_id={client_id}&redirect_uri={redirect_uri}&response_type=code&scope={scope}&state={state}
```

#### 参数

| 参数 | 必填 | 说明 |
|------|------|------|
| `client_id` | 是 | 子系统的 Client ID |
| `redirect_uri` | 是 | 授权完成后的回调地址，必须与注册时一致 |
| `response_type` | 是 | 固定值 `code` |
| `scope` | 否 | 请求的权限范围，空格分隔 |
| `state` | 否 | 防 CSRF 的随机字符串 |

#### 响应

- **已登录且已授权**：302 重定向到 `redirect_uri?code={code}&state={state}`
- **已登录未授权**：显示授权确认页面
- **未登录**：重定向到登录页面，登录后自动跳回

---

### 2. 确认授权

用户在授权页面点击「允许访问」后触发。

#### 请求

```http
POST /oauth/authorize
Content-Type: application/x-www-form-urlencoded

client_id={client_id}&redirect_uri={redirect_uri}&state={state}&scope={scope}
```

#### 参数

| 参数 | 必填 | 说明 |
|------|------|------|
| `client_id` | 是 | 子系统的 Client ID |
| `redirect_uri` | 是 | 回调地址 |
| `state` | 否 | 原样返回的状态值 |
| `scope` | 否 | 请求的权限范围 |

#### 响应

302 重定向到 `redirect_uri?code={code}&state={state}`

> 授权后 24 小时内同一子系统无需再次确认

---

## Token 端点

### 1. 授权码换取 Token

用授权码换取 Access Token 和 Refresh Token。

#### 请求

```http
POST /oauth/token
Content-Type: application/x-www-form-urlencoded

grant_type=authorization_code&
client_id={client_id}&
client_secret={client_secret}&
code={code}&
redirect_uri={redirect_uri}
```

#### 参数

| 参数 | 必填 | 说明 |
|------|------|------|
| `grant_type` | 是 | 固定值 `authorization_code` |
| `client_id` | 是 | 子系统的 Client ID |
| `client_secret` | 是 | 子系统的 Client Secret |
| `code` | 是 | 授权码（一次性使用，5 分钟有效） |
| `redirect_uri` | 是 | 必须与授权请求时一致 |

#### 成功响应

```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
    "refresh_token": "a1b2c3d4e5f6...",
    "token_type": "Bearer",
    "expires_in": 3600
}
```

#### 错误响应

| 错误码 | 说明 |
|--------|------|
| `invalid_client` | Client ID 或 Secret 错误 |
| `invalid_grant` | 授权码无效或 redirect_uri 不匹配 |
| `expired_grant` | 授权码已过期（超过 5 分钟） |

---

### 2. 刷新 Token

用 Refresh Token 获取新的 Access Token。

#### 请求

```http
POST /oauth/token
Content-Type: application/x-www-form-urlencoded

grant_type=refresh_token&
client_id={client_id}&
client_secret={client_secret}&
refresh_token={refresh_token}
```

#### 参数

| 参数 | 必填 | 说明 |
|------|------|------|
| `grant_type` | 是 | 固定值 `refresh_token` |
| `client_id` | 是 | 子系统的 Client ID |
| `client_secret` | 是 | 子系统的 Client Secret |
| `refresh_token` | 是 | 之前的 Refresh Token（一次性使用） |

#### 成功响应

```json
{
    "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9...",
    "refresh_token": "f6e5d4c3b2a1...",
    "token_type": "Bearer",
    "expires_in": 3600
}
```

#### 错误响应

| 错误码 | 说明 |
|--------|------|
| `invalid_client` | Client ID 或 Secret 错误 |
| `invalid_grant` | Refresh Token 无效或已使用 |

---

## UserInfo 端点

获取当前登录用户的信息。

### 请求

```http
GET /oauth/userinfo
Authorization: Bearer {access_token}
```

### 成功响应

```json
{
    "sub": "1",
    "name": "张三",
    "email": "zhangsan@example.com",
    "roles": ["admin", "editor"],
    "permissions": ["user:read", "user:write", "order:read"]
}
```

### 字段说明

| 字段 | 类型 | 说明 |
|------|------|------|
| `sub` | string | 用户唯一标识 |
| `name` | string | 用户姓名 |
| `email` | string | 用户邮箱 |
| `roles` | array | 用户角色列表 |
| `permissions` | array | 用户权限列表 |

### 错误响应

| 状态码 | 说明 |
|--------|------|
| 401 | 未提供 Token 或 Token 无效 |

---

## Token 内省

验证 Token 的有效性（RFC 7662）。

### 请求

```http
POST /oauth/introspect
Content-Type: application/x-www-form-urlencoded

token={access_token}&
client_id={client_id}&
client_secret={client_secret}
```

### 参数

| 参数 | 必填 | 说明 |
|------|------|------|
| `token` | 是 | 要验证的 Token |
| `client_id` | 是 | 子系统的 Client ID |
| `client_secret` | 是 | 子系统的 Client Secret |

### 响应

**Token 有效：**

```json
{
    "active": true,
    "sub": "1",
    "client_id": "your-client-id"
}
```

**Token 无效：**

```json
{
    "active": false,
    "sub": null,
    "client_id": null
}
```

---

## Token 撤销

撤销指定的 Token。

### 请求

```http
POST /oauth/revoke
Content-Type: application/x-www-form-urlencoded

token={access_token}&
client_id={client_id}&
client_secret={client_secret}
```

### 参数

| 参数 | 必填 | 说明 |
|------|------|------|
| `token` | 是 | 要撤销的 Token |
| `client_id` | 是 | 子系统的 Client ID |
| `client_secret` | 是 | 子系统的 Client Secret |

### 响应

```json
{
    "message": "Token 已撤销"
}
```

> 撤销后 Token 将立即失效，无法再用于访问资源

---

## JWKS 端点

获取用于验证 JWT 签名的公钥。

### 请求

```http
GET /.well-known/jwks.json
```

### 响应

```json
{
    "keys": [
        {
            "kty": "RSA",
            "alg": "RS256",
            "use": "sig",
            "kid": "sso-main-key",
            "n": "0vx7agoebGcQSuuPiLJXZptN9nndrQmbXEps2aiAFbWhM...",
            "e": "AQAB"
        }
    ]
}
```

### 字段说明

| 字段 | 说明 |
|------|------|
| `kty` | 密钥类型（RSA） |
| `alg` | 算法（RS256） |
| `use` | 用途（sig = 签名） |
| `kid` | 密钥 ID |
| `n` | RSA 模数（Base64URL 编码） |
| `e` | RSA 指数（Base64URL 编码） |

---

## 错误码

### OAuth 标准错误码

| 错误码 | HTTP 状态码 | 说明 |
|--------|-------------|------|
| `invalid_request` | 400 | 请求参数缺失或无效 |
| `invalid_client` | 401 | Client 认证失败 |
| `invalid_grant` | 400 | 授权码或 Refresh Token 无效 |
| `expired_grant` | 400 | 授权码已过期 |
| `unauthorized_client` | 400 | 客户端无权使用此授权模式 |
| `unsupported_grant_type` | 400 | 不支持的授权模式 |
| `invalid_scope` | 400 | 请求的 Scope 无效 |
| `invalid_token` | 400 | Token 格式无效 |
| `invalid_user` | 400 | 用户不存在 |

### HTTP 状态码

| 状态码 | 说明 |
|--------|------|
| 200 | 请求成功 |
| 302 | 重定向（授权流程） |
| 400 | 请求参数错误 |
| 401 | 认证失败 |
| 403 | 权限不足 |
| 404 | 资源不存在 |
| 419 | CSRF Token 过期 |
| 429 | 请求过于频繁 |
| 500 | 服务器内部错误 |

---

## 集成示例

### PHP (Laravel)

```php
// 1. 生成授权 URL
$authUrl = config('app.url') . '/oauth/authorize?' . http_build_query([
    'client_id' => config('sso.client_id'),
    'redirect_uri' => config('sso.redirect_uri'),
    'response_type' => 'code',
    'scope' => 'profile email',
    'state' => bin2hex(random_bytes(16)),
]);

// 2. 回调处理
public function callback(Request $request)
{
    $response = Http::post(config('app.url') . '/oauth/token', [
        'grant_type' => 'authorization_code',
        'client_id' => config('sso.client_id'),
        'client_secret' => config('sso.client_secret'),
        'code' => $request->code,
        'redirect_uri' => config('sso.redirect_uri'),
    ]);

    $token = $response->json();

    // 存储 Token
    session(['sso_token' => $token]);
}

// 3. 获取用户信息
public function getUserInfo()
{
    $token = session('sso_token');

    $response = Http::withToken($token['access_token'])
        ->get(config('app.url') . '/oauth/userinfo');

    return $response->json();
}

// 4. 刷新 Token
public function refreshToken()
{
    $token = session('sso_token');

    $response = Http::post(config('app.url') . '/oauth/token', [
        'grant_type' => 'refresh_token',
        'client_id' => config('sso.client_id'),
        'client_secret' => config('sso.client_secret'),
        'refresh_token' => $token['refresh_token'],
    ]);

    session(['sso_token' => $response->json()]);
}
```

### JavaScript (Fetch API)

```javascript
// 1. 重定向到授权页面
function redirectToSSO() {
    const params = new URLSearchParams({
        client_id: SSO_CLIENT_ID,
        redirect_uri: SSO_REDIRECT_URI,
        response_type: 'code',
        scope: 'profile email',
        state: generateState(),
    });
    window.location.href = `${SSO_URL}/oauth/authorize?${params}`;
}

// 2. 用授权码换取 Token
async function exchangeCodeForToken(code) {
    const response = await fetch(`${SSO_URL}/oauth/token`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            grant_type: 'authorization_code',
            client_id: SSO_CLIENT_ID,
            client_secret: SSO_CLIENT_SECRET,
            code: code,
            redirect_uri: SSO_REDIRECT_URI,
        }),
    });
    return response.json();
}

// 3. 获取用户信息
async function getUserInfo(accessToken) {
    const response = await fetch(`${SSO_URL}/oauth/userinfo`, {
        headers: { Authorization: `Bearer ${accessToken}` },
    });
    return response.json();
}

// 4. 刷新 Token
async function refreshToken(refreshToken) {
    const response = await fetch(`${SSO_URL}/oauth/token`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
            grant_type: 'refresh_token',
            client_id: SSO_CLIENT_ID,
            client_secret: SSO_CLIENT_SECRET,
            refresh_token: refreshToken,
        }),
    });
    return response.json();
}
```

### Go

```go
package main

import (
    "encoding/json"
    "fmt"
    "net/http"
    "net/url"
    "strings"
)

const (
    SSOURL        = "http://localhost:8000"
    ClientID      = "your-client-id"
    ClientSecret  = "your-client-secret"
    RedirectURI   = "http://localhost:3000/callback"
)

// 生成授权 URL
func GetAuthURL(state string) string {
    params := url.Values{
        "client_id":     {ClientID},
        "redirect_uri":  {RedirectURI},
        "response_type": {"code"},
        "scope":         {"profile email"},
        "state":         {state},
    }
    return fmt.Sprintf("%s/oauth/authorize?%s", SSOURL, params.Encode())
}

// 用授权码换取 Token
func ExchangeCodeForToken(code string) (map[string]interface{}, error) {
    data := url.Values{
        "grant_type":    {"authorization_code"},
        "client_id":     {ClientID},
        "client_secret": {ClientSecret},
        "code":          {code},
        "redirect_uri":  {RedirectURI},
    }

    resp, err := http.Post(
        SSOURL+"/oauth/token",
        "application/x-www-form-urlencoded",
        strings.NewReader(data.Encode()),
    )
    if err != nil {
        return nil, err
    }
    defer resp.Body.Close()

    var result map[string]interface{}
    json.NewDecoder(resp.Body).Decode(&result)
    return result, nil
}

// 获取用户信息
func GetUserInfo(accessToken string) (map[string]interface{}, error) {
    req, _ := http.NewRequest("GET", SSOURL+"/oauth/userinfo", nil)
    req.Header.Set("Authorization", "Bearer "+accessToken)

    resp, err := http.DefaultClient.Do(req)
    if err != nil {
        return nil, err
    }
    defer resp.Body.Close()

    var result map[string]interface{}
    json.NewDecoder(resp.Body).Decode(&result)
    return result, nil
}
```

---

## 安全建议

1. **始终使用 HTTPS** — 生产环境必须启用 HTTPS
2. **验证 state 参数** — 防止 CSRF 攻击
3. **安全存储 Secret** — Client Secret 不要暴露在前端代码中
4. **及时刷新 Token** — Access Token 过期前使用 Refresh Token 刷新
5. **撤销不用的 Token** — 用户登出时调用撤销接口
6. **限制 Scope** — 只请求必要的权限范围
