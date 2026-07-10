<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role;

class SubsystemRole extends Model
{
    protected $fillable = ['subsystem', 'role_id'];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * 获取指定子系统的角色列表
     */
    public static function getRolesForSubsystem(string $subsystem)
    {
        return static::where('subsystem', $subsystem)
            ->with('role')
            ->get()
            ->pluck('role');
    }

    /**
     * 获取用户在指定子系统的角色
     */
    public static function getUserRolesForSubsystem(User $user, string $subsystem)
    {
        $roleIds = static::where('subsystem', $subsystem)->pluck('role_id');

        return $user->roles()->whereIn('roles.id', $roleIds)->pluck('name')->toArray();
    }

    /**
     * 同步子系统的可用角色
     */
    public static function syncSubsystemRoles(string $subsystem, array $roleIds): void
    {
        static::where('subsystem', $subsystem)->delete();

        foreach ($roleIds as $roleId) {
            static::create([
                'subsystem' => $subsystem,
                'role_id' => $roleId,
            ]);
        }
    }
}
