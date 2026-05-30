<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 创建超级管理员角色（系统预置，不可删除）
        Role::create(['name' => 'super-admin']);

        // 创建示例角色
        Role::create(['name' => 'viewer']);
    }
}
