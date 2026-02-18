<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_correct():void{

    $email = 'nakayama@gmail.com';
        
        $response = $this->postJson('api/register',[
            'name' => '中山',
            'email' => $email,
            'password' => '12345',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'token',
                    'name',
                    'email',
                ],
            ]);

        $this->assertDatabaseHas('users',[
            'name' => '中山',
            'email' => $email,
        ]);

    }

    public function test_user_can_login_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@gmail.com',
            'password' => Hash::make('12345'),
        ]);
        

        // ログイン実施
        $response = $this->postJson('/api/login', [
            'email' => 'test@gmail.com',
            'password' => '12345',
        ]);

        // レスポンスの確認
        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'token',
                    'name',
                    'email',
                ],
            ]);

        $this->assertCount(1, $user->tokens);

    }
}
