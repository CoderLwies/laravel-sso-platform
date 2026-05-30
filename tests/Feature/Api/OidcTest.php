<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Laravel\Passport\Client;
use Illuminate\Support\Str;

class OidcTest extends TestCase
{
    public function test_oidc_discovery_endpoint(): void
    {
        $response = $this->get('/.well-known/openid-configuration');
        $response->assertStatus(200);
        $response->assertJson(['response_types_supported' => ['code']]);
    }

    public function test_authorize_requires_authentication(): void
    {
        $user = User::factory()->create();
        $client = $this->makeClient($user);

        $response = $this->get('/oauth/authorize?' . http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'http://localhost:3000/auth/callback',
            'response_type' => 'code',
        ]));
        $response->assertRedirect('/login');
    }

    public function test_authorize_returns_302(): void
    {
        $user = User::factory()->create();
        $client = $this->makeClient($user);

        $this->actingAs($user);

        $response = $this->get('/oauth/authorize?' . http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'http://localhost:3000/auth/callback',
            'response_type' => 'code',
            'state' => 'xyz',
        ]));
        $response->assertStatus(302);
    }

    public function test_oidc_discovery_has_required_fields(): void
    {
        $response = $this->get('/.well-known/openid-configuration');
        $response->assertJsonStructure([
            'issuer',
            'authorization_endpoint',
            'token_endpoint',
            'userinfo_endpoint',
            'introspection_endpoint',
            'jwks_uri',
        ]);
    }

    public function test_userinfo_requires_bearer_token(): void
    {
        $response = $this->getJson('/oauth/userinfo');
        $this->assertContains($response->status(), [401, 302]);
    }

    private function makeClient(User $user): Client
    {
        return Client::forceCreate([
            'id' => Str::uuid(),
            'owner_type' => User::class,
            'owner_id' => $user->id,
            'name' => '测试子系统',
            'secret' => 'test-secret-123',
            'redirect_uris' => json_encode(['http://localhost:3000/auth/callback']),
            'grant_types' => json_encode(['authorization_code']),
            'revoked' => false,
        ]);
    }
}
