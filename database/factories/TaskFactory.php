<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Task;
use Illuminate\Support\Str;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(), // 既存のユーザーからランダムに紐付け
            'title' => fake()->realText(20), // 日本語設定なら日本語で20文字程度の題名
            'description' => fake()->realText(100), // 100文字程度の詳細
            'is_completed' => fake()->boolean(20), // 20%の確率で「完了」にする
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'), // 過去1ヶ月のランダムな日時
        ];
    }
}
