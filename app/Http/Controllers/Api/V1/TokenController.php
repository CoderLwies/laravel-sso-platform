<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SubsystemRole;
use App\Models\User;
use App\Services\AuditService;
use App\Services\TokenBlacklistService;
use App\Services\TokenService;
use Illuminate\Http\Request;
use Laravel\Passport\Client;

class TokenController extends Controller
{
    public function __construct(
        private TokenService $tokenService,
        private TokenBlacklistService $blacklist
    ) {}

    public function issue(Request $request)
    {
        $grantType = $request->input('grant_type');

        if ($grantType === 'refresh_token') {
            return $this->handleRefreshToken($request);
        }

        return $this->handleAuthorizationCode($request);
    }

    private function handleAuthorizationCode(Request $request)
    {
        $request->validate([
            'grant_type' => 'required|in:authorization_code',
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
            'code' => 'required|string',
            'redirect_uri' => 'required|url',
        ]);

        $client = Client::find($request->client_id);
        if (! $client || $client->secret !== $request->client_secret) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $authCodeKey = 'oauth_auth_code_'.$request->code;
        $authCodeData = session($authCodeKey);

        if (! $authCodeData) {
            return response()->json(['error' => 'invalid_grant'], 400);
        }

        session()->forget($authCodeKey);

        if ($authCodeData['redirect_uri'] !== $request->redirect_uri) {
            return response()->json(['error' => 'invalid_grant'], 400);
        }

        // 授权码 5 分钟过期
        if (now()->diffInMinutes($authCodeData['created_at']) > 5) {
            return response()->json(['error' => 'expired_grant'], 400);
        }

        $user = User::find($authCodeData['user_id']);
        if (! $user) {
            return response()->json(['error' => 'invalid_user'], 400);
        }

        return $this->buildTokenResponse($user, $request->client_id, $request);
    }

    private function handleRefreshToken(Request $request)
    {
        $request->validate([
            'grant_type' => 'required|in:refresh_token',
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
            'refresh_token' => 'required|string',
        ]);

        $client = Client::find($request->client_id);
        if (! $client || $client->secret !== $request->client_secret) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $refreshData = $this->tokenService->validateRefreshToken($request->refresh_token);
        if (! $refreshData || $refreshData['client_id'] !== $request->client_id) {
            return response()->json(['error' => 'invalid_grant'], 400);
        }

        // 撤销旧 refresh token（一次性使用）
        $this->tokenService->revokeRefreshToken($request->refresh_token);

        $user = User::find($refreshData['user_id']);
        if (! $user) {
            return response()->json(['error' => 'invalid_user'], 400);
        }

        return $this->buildTokenResponse($user, $request->client_id, $request);
    }

    private function buildTokenResponse(User $user, string $clientId, Request $request)
    {
        // 获取全局角色
        $allRoles = $user->getRoleNames()->toArray();

        // 获取子系统特定角色
        $subsystemRoles = SubsystemRole::getUserRolesForSubsystem($user, $clientId);

        // 合并角色（子系统角色 + 全局角色中属于该子系统的）
        $roles = ! empty($subsystemRoles) ? $subsystemRoles : $allRoles;

        $permissions = $user->getAllPermissions()->pluck('name')->toArray();

        // 解析请求的 scopes
        $requestedScopes = $request->scope ? explode(' ', $request->scope) : [];

        $accessToken = $this->tokenService->issueAccessToken([
            'sub' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'client_id' => $clientId,
            'roles' => $roles,
            'permissions' => $permissions,
            'scopes' => $requestedScopes,
        ]);

        $refreshToken = bin2hex(random_bytes(32));
        $this->tokenService->storeRefreshToken($refreshToken, $user->id, $clientId, []);

        app(AuditService::class)->tokenIssue($user->id, $clientId, $request);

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

        // 验证客户端身份
        $client = Client::find($request->client_id);
        if (! $client || $client->secret !== $request->client_secret) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $claims = $this->tokenService->validateToken($request->token);

        return response()->json([
            'active' => $claims !== null,
            'sub' => $claims['sub'] ?? null,
            'client_id' => $claims['client_id'] ?? null,
        ]);
    }

    public function revoke(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'client_id' => 'required|string',
            'client_secret' => 'required|string',
        ]);

        // 验证客户端身份
        $client = Client::find($request->client_id);
        if (! $client || $client->secret !== $request->client_secret) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $jti = $this->tokenService->getJtiFromToken($request->token);
        if (! $jti) {
            return response()->json(['error' => 'invalid_token'], 400);
        }

        // 黑名单保留到 Token 原始过期时间（默认 1 小时后）
        $this->blacklist->revoke($jti, now()->addHour()->timestamp);

        app(AuditService::class)->tokenRevoke($jti);

        return response()->json(['message' => 'Token 已撤销']);
    }
}
