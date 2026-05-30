<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TokenService;
use App\Services\TokenBlacklistService;
use Illuminate\Http\Request;
use Laravel\Passport\Client;
use App\Models\User;
use App\Models\AuditLog;

class TokenController extends Controller
{
    public function __construct(
        private TokenService $tokenService,
        private TokenBlacklistService $blacklist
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

        $client = Client::find($request->client_id);
        if (!$client || $client->secret !== $request->client_secret) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $authCodeKey = 'oauth_auth_code_' . $request->code;
        $authCodeData = session($authCodeKey);

        if (!$authCodeData) {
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
        if (!$user) {
            return response()->json(['error' => 'invalid_user'], 400);
        }

        $roles = $user->getRoleNames()->toArray();
        $permissions = $user->getAllPermissions()->pluck('name')->toArray();

        $accessToken = $this->tokenService->issueAccessToken([
            'sub' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'client_id' => $request->client_id,
            'roles' => $roles,
            'permissions' => $permissions,
        ]);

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
        ]);

        $claims = $this->tokenService->validateToken($request->token);

        return response()->json([
            'active' => $claims !== null,
            'sub' => $claims['sub'] ?? null,
            'client_id' => $claims['client_id'] ?? null,
        ]);
    }

    public function revoke(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        $jti = $this->tokenService->getJtiFromToken($request->token);
        if (!$jti) {
            return response()->json(['error' => 'invalid_token'], 400);
        }

        // 黑名单保留到 Token 原始过期时间（默认 1 小时后）
        $this->blacklist->revoke($jti, now()->addHour()->timestamp);

        return response()->json(['message' => 'Token 已撤销']);
    }
}
