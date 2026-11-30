<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test successful registration.
     */
    public function test_user_can_register_via_api(): void
    {
        $payload = [
            'name'                  => 'John Consignee',
            'email'                 => 'john@consignee.com',
            'password'              => 'Secret123!',
            'password_confirmation' => 'Secret123!',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => [
                    'user' => ['id', 'name', 'email', 'role'],
                    'token',
                    'token_type',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@consignee.com',
            'role'  => User::ROLE_CUSTOMER,
        ]);
    }

    /**
     * Test login with valid credentials returns Sanctum token.
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email'    => 'operator@cargotrace.com',
            'password' => bcrypt('password123'),
            'role'     => User::ROLE_OPERATOR,
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'operator@cargotrace.com',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'data' => ['token', 'user'],
            ]);
    }

    /**
     * Test login with invalid credentials returns 422.
     */
    public function test_login_with_invalid_credentials_is_rejected(): void
    {
        User::factory()->create([
            'email'    => 'user@cargotrace.com',
            'password' => bcrypt('correct-password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'    => 'user@cargotrace.com',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test accessing protected endpoints without authentication token returns 401.
     */
    public function test_protected_endpoints_require_authentication(): void
    {
        $response = $this->getJson('/api/user');
        $response->assertStatus(401);

        $responseShipments = $this->getJson('/api/shipments');
        $responseShipments->assertStatus(401);
    }
}
