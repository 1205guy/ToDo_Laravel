<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = \App\Models\User::all();

        $users->each(function ($user) {
            \App\Models\Task::factory()
                ->count(rand(1, 10))
                ->create([
                    'user_id' => $user->id,
                ]);
        });
    }
}
