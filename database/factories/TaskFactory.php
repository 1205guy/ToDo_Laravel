<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::all()->random()->id, // 既存のユーザーからランダムに紐付け
            'title' => fake()->realText(20), // 日本語設定なら日本語で20文字程度の題名
            'description' => fake()->realText(100), // 100文字程度の詳細
            'is_completed' => fake()->boolean(20), // 20%の確率で「完了」にする
            'created_at' => fake()->dateTimeBetween('-1 month', 'now'), // 過去1ヶ月のランダムな日時
        ];
    }
}
