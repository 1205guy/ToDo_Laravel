<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_user_can_login_correct_credentials(): void
    {

        // 仮ユーザー作成
        $user = User::factory()->created([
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
                'access_token',
                'token_type',
            ]);

        $this->assertCount(1, $user->tokens);

    }
}
