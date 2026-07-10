<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    private User $admin;

    private User $targetUser;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'super-admin']);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('super-admin');
        $this->targetUser = User::factory()->create();
    }

    public function test_admin_can_view_users(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee($this->targetUser->email);
    }

    public function test_admin_can_create_user(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/users', [
            'name' => '新用户',
            'email' => 'new@test.com',
            'password' => 'Password1',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['email' => 'new@test.com']);
    }

    public function test_admin_can_edit_user(): void
    {
        $response = $this->actingAs($this->admin)->put("/admin/users/{$this->targetUser->id}", [
            'name' => '新名字',
            'email' => $this->targetUser->email,
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['name' => '新名字']);
    }

    public function test_admin_can_assign_roles(): void
    {
        $role = Role::create(['name' => 'viewer']);
        $response = $this->actingAs($this->admin)->post("/admin/users/{$this->targetUser->id}/roles", [
            'roles' => [$role->id],
        ]);
        $response->assertRedirect();
        $this->assertTrue($this->targetUser->fresh()->hasRole('viewer'));
    }

    public function test_admin_can_remove_all_roles(): void
    {
        $role = Role::create(['name' => 'temp']);
        $this->targetUser->assignRole($role);

        $response = $this->actingAs($this->admin)->post("/admin/users/{$this->targetUser->id}/roles", [
            'roles' => [],
        ]);
        $response->assertRedirect();
        $this->assertTrue($this->targetUser->fresh()->roles->isEmpty());
    }

    public function test_admin_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$this->admin->id}");
        $response->assertSessionHasErrors();
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_admin_can_delete_other_user(): void
    {
        $response = $this->actingAs($this->admin)->delete("/admin/users/{$this->targetUser->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('users', ['id' => $this->targetUser->id]);
    }
}
