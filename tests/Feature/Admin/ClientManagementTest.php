<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Support\Str;
use Laravel\Passport\Client;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClientManagementTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'super-admin']);
        $this->admin = User::factory()->create();
        $this->admin->assignRole('super-admin');
    }

    public function test_client_list_requires_auth(): void
    {
        $response = $this->get('/admin/clients');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_clients(): void
    {
        Client::forceCreate([
            'id' => Str::uuid(),
            'owner_type' => User::class,
            'owner_id' => $this->admin->id,
            'name' => '测试子系统',
            'secret' => 'secret',
            'redirect_uris' => json_encode(['http://test.com/callback']),
            'grant_types' => json_encode(['authorization_code']),
            'revoked' => false,
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/clients');
        $response->assertStatus(200);
        $response->assertSee('测试子系统');
    }

    public function test_admin_can_create_client(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/clients', [
            'name' => '新子系统',
            'redirect_uri' => 'https://new-system.com/callback',
        ]);
        $response->assertRedirect();
        $this->assertDatabaseHas('oauth_clients', [
            'name' => '新子系统',
        ]);
    }

    public function test_admin_can_delete_client(): void
    {
        $client = Client::forceCreate([
            'id' => Str::uuid(),
            'owner_type' => User::class,
            'owner_id' => $this->admin->id,
            'name' => '待删除',
            'secret' => 'secret',
            'redirect_uris' => json_encode(['http://del.com/callback']),
            'grant_types' => json_encode(['authorization_code']),
            'revoked' => false,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/clients/{$client->id}");
        $response->assertRedirect();
        $this->assertDatabaseMissing('oauth_clients', ['id' => $client->id]);
    }
}
