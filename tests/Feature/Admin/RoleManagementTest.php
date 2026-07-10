<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'super-admin']);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('super-admin');
    }

    public function test_admin_can_view_roles(): void
    {
        Role::create(['name' => 'test-role']);
        $response = $this->actingAs($this->admin)->get('/admin/roles');
        $response->assertStatus(200);
        $response->assertSee('test-role');
    }

    public function test_admin_can_create_role(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'editor',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('roles', ['name' => 'editor']);
    }

    public function test_admin_can_create_role_with_permissions(): void
    {
        $perm = Permission::create(['name' => 'article:publish']);
        $response = $this->actingAs($this->admin)->post('/admin/roles', [
            'name' => 'publisher',
            'permissions' => [$perm->id],
        ]);
        $response->assertRedirect();
        $role = Role::where('name', 'publisher')->first();
        $this->assertTrue($role->hasPermissionTo('article:publish'));
    }

    public function test_super_admin_role_cannot_be_deleted(): void
    {
        $role = Role::findOrCreate('super-admin');
        $response = $this->actingAs($this->admin)->delete("/admin/roles/{$role->id}");
        $response->assertSessionHasErrors();
        $this->assertDatabaseHas('roles', ['name' => 'super-admin']);
    }
}
