<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditService
{
    public function log(
        string $action,
        string $description,
        ?int $userId = null,
        ?Request $request = null,
        ?array $metadata = null
    ): AuditLog {
        return AuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => $request?->ip() ?? request()->ip(),
            'user_agent' => $request?->userAgent() ?? request()->userAgent(),
            'metadata' => $metadata,
        ]);
    }

    public function login(int $userId, Request $request): AuditLog
    {
        return $this->log('login', '用户登录', $userId, $request);
    }

    public function tokenIssue(int $userId, string $clientId, Request $request): AuditLog
    {
        return $this->log('token_issue', "颁发 Token（Client: {$clientId}）", $userId, $request, [
            'client_id' => $clientId,
        ]);
    }

    public function roleChange(int $userId, array $oldRoles, array $newRoles): AuditLog
    {
        return $this->log('role_change', "用户角色变更", $userId, null, [
            'old' => $oldRoles,
            'new' => $newRoles,
        ]);
    }
}
