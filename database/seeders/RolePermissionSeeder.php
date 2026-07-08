<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 创建超级管理员角色（系统预置，不可删除）
        Role::firstOrCreate(['name' => 'super-admin']);
        Role::firstOrCreate(['name' => 'viewer']);

        // Java 子系统权限
        Permission::firstOrCreate(['name' => 'order:read',     'subsystem' => '订单管理系统']);
        Permission::firstOrCreate(['name' => 'order:write',    'subsystem' => '订单管理系统']);
        Permission::firstOrCreate(['name' => 'order:delete',   'subsystem' => '订单管理系统']);
        Permission::firstOrCreate(['name' => 'refund:approve', 'subsystem' => '订单管理系统']);
        Permission::firstOrCreate(['name' => 'refund:read',    'subsystem' => '订单管理系统']);

        // Go 子系统权限
        Permission::firstOrCreate(['name' => 'report:view',    'subsystem' => '报表系统']);
        Permission::firstOrCreate(['name' => 'report:export',  'subsystem' => '报表系统']);
        Permission::firstOrCreate(['name' => 'report:schedule','subsystem' => '报表系统']);

        $this->command->info('权限种子数据已创建');
    }
}
