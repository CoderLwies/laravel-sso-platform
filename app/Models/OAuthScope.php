<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OAuthScope extends Model
{
    protected $fillable = ['name', 'description', 'subsystem'];

    /**
     * 获取所有 scope 的名称列表
     */
    public static function getScopeNames(): array
    {
        return static::pluck('name')->toArray();
    }

    /**
     * 验证 scope 是否有效
     */
    public static function validateScopes(array $scopes): array
    {
        $validScopes = static::pluck('name')->toArray();

        return array_intersect($scopes, $validScopes);
    }

    /**
     * 获取子系统的 scopes
     */
    public static function getSubsystemScopes(?string $subsystem): array
    {
        $query = static::query();

        if ($subsystem) {
            $query->where('subsystem', $subsystem)->orWhereNull('subsystem');
        }

        return $query->get()->toArray();
    }
}
