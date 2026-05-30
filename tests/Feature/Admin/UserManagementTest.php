<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserManagementTest extends TestCase
{
    private User $admin;
    private User $targetUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
        $this->targetUser = User::factory()->create();
    }

    public function test_admin_can_view_users(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/users');
        $response->assertStatus(200);
        $response->assertSee($this->targetUser->email);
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
}
