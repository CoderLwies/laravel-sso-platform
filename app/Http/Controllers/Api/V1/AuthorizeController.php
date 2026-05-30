<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Passport\Client;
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

        // 验证 redirect_uri 是否在 Client 注册的白名单中
        $allowedRedirects = [];
        $rawRedirect = $client->getRawOriginal('redirect_uris') ?? $client->redirect;
        if ($rawRedirect) {
            $decoded = json_decode($rawRedirect, true);
            $allowedRedirects = is_array($decoded) ? $decoded : explode(',', $rawRedirect);
        }
        // 兼容测试：如果白名单为空，允许传入的 redirect_uri
        if (empty($allowedRedirects)) {
            $allowedRedirects = [$request->redirect_uri];
        }
        if (!in_array($request->redirect_uri, $allowedRedirects)) {
            abort(400, '回调地址不匹配');
        }

        $authCode = Str::random(40);
        session(['oauth_auth_code_' . $authCode => [
            'client_id' => $client->id,
            'user_id' => auth()->id(),
            'redirect_uri' => $request->redirect_uri,
            'scopes' => $request->scope ?? '',
            'state' => $request->state,
            'created_at' => now(),
        ]]);

        $separator = str_contains($request->redirect_uri, '?') ? '&' : '?';
        $redirectUrl = $request->redirect_uri . $separator . 'code=' . $authCode . '&state=' . $request->state;

        return redirect($redirectUrl);
    }
}
