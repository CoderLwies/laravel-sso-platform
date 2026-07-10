<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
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

    // === 认证相关 ===

    public function login(int $userId, Request $request): AuditLog
    {
        return $this->log('login', '用户登录', $userId, $request);
    }

    public function loginFailed(string $email, Request $request): AuditLog
    {
        return $this->log('login_failed', "登录失败：{$email}", null, $request, [
            'email' => $email,
        ]);
    }

    public function logout(User $user): AuditLog
    {
        return $this->log('logout', '用户登出', $user->id);
    }

    // === Token 相关 ===

    public function tokenIssue(int $userId, string $clientId, Request $request): AuditLog
    {
        return $this->log('token_issue', "颁发 Token（Client: {$clientId}）", $userId, $request, [
            'client_id' => $clientId,
        ]);
    }

    public function tokenRevoke(string $jti, ?int $userId = null): AuditLog
    {
        return $this->log('token_revoke', '撤销 Token', $userId, null, [
            'jti' => $jti,
        ]);
    }

    // === 用户管理 ===

    public function userCreated(User $target): AuditLog
    {
        return $this->log('user_created', "创建用户：{$target->name}（{$target->email}）", null, null, [
            'target_user_id' => $target->id,
        ]);
    }

    public function userUpdated(User $target): AuditLog
    {
        return $this->log('user_updated', "编辑用户：{$target->name}", null, null, [
            'target_user_id' => $target->id,
        ]);
    }

    public function passwordReset(User $target): AuditLog
    {
        return $this->log('password_reset', "重置密码：{$target->name}（{$target->email}）", null, null, [
            'target_user_id' => $target->id,
        ]);
    }

    public function userDeleted(string $name, string $email): AuditLog
    {
        return $this->log('user_deleted', "删除用户：{$name}（{$email}）");
    }

    // === 角色管理 ===

    public function roleChange(int $userId, array $oldRoles, array $newRoles): AuditLog
    {
        return $this->log('role_change', '用户角色变更', $userId, null, [
            'old' => $oldRoles,
            'new' => $newRoles,
        ]);
    }

    public function roleCreated(string $roleName): AuditLog
    {
        return $this->log('role_created', "创建角色：{$roleName}");
    }

    public function roleUpdated(string $roleName): AuditLog
    {
        return $this->log('role_updated', "编辑角色：{$roleName}");
    }

    public function roleDeleted(string $roleName): AuditLog
    {
        return $this->log('role_deleted', "删除角色：{$roleName}");
    }

    // === 权限管理 ===

    public function permissionCreated(string $permName): AuditLog
    {
        return $this->log('permission_created', "创建权限：{$permName}");
    }

    public function permissionDeleted(string $permName): AuditLog
    {
        return $this->log('permission_deleted', "删除权限：{$permName}");
    }

    // === 客户端管理 ===

    public function clientCreated(string $clientName): AuditLog
    {
        return $this->log('client_created', "注册子系统：{$clientName}");
    }

    public function clientDeleted(string $clientName): AuditLog
    {
        return $this->log('client_deleted', "移除子系统：{$clientName}");
    }

    // === 会话管理 ===

    public function sessionTerminated(string $targetUser): AuditLog
    {
        return $this->log('session_terminated', "强制下线：{$targetUser}");
    }
}
