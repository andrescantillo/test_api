<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * [Description for testLogin]
     *
     * @author     Andres Cantillo Nava
     */
    public function testLogin()
    {
        User::factory()->create([
            'nick' => 'testlogin',
            'password' => '123456789',
        ]);

        $response = $this->postJson('api/auth/login',[
            'nick' => 'testlogin',
            'password' => '123456789',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['data' => ['user' => ['id', 'nick', 'role'], 'access_token']])
            ->assertJsonMissingPath('data.user.password');
    }

    /**
     * [Description for testLoginWithInvalidCredentials]
     *
     * @author     Andres Cantillo Nava
     */
    public function testLoginWithInvalidCredentials()
    {
        User::factory()->create(['nick' => 'testlogin']);

        $response = $this->postJson('api/auth/login',[
            'nick' => 'testlogin',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401)->assertJsonPath('status', 'Error');
    }

    /**
     * [Description for testLoginValidation]
     *
     * @author     Andres Cantillo Nava
     */
    public function testLoginValidation()
    {
        $response = $this->postJson('api/auth/login', []);

        $response->assertStatus(422)
            ->assertJsonPath('data', null)
            ->assertJsonValidationErrors(['nick', 'password'], 'errors');
    }

    /**
     * [Description for testRegister]
     *
     * @author     Andres Cantillo Nava
     */
    public function testRegister()
    {
        $response = $this->postJson('api/auth/register',[
            'name' => 'Test Register',
            'nick' => 'testregister',
            'email' => 'register@example.com',
            'password' => '123456789',
            'role' => 'admin',
        ]);

        $response->assertStatus(201)->assertJsonPath('data.user.role', 'user');

        $this->assertDatabaseHas('users', ['nick' => 'testregister', 'role' => 'user']);
    }

    /**
     * [Description for testLogoutRevokesToken]
     *
     * @author     Andres Cantillo Nava
     */
    public function testLogoutRevokesToken()
    {
        $user = User::factory()->create();
        $token = $user->createToken('authToken')->plainTextToken;

        $this->withToken($token)->postJson('api/auth/logout')->assertStatus(200);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /**
     * [Description for testProtectedRoutesRequireToken]
     *
     * @author     Andres Cantillo Nava
     */
    public function testProtectedRoutesRequireToken()
    {
        $this->getJson('api/companies')->assertStatus(401)->assertJsonPath('code', 401);

        $this->get('api/employees')->assertStatus(401);
    }
}
