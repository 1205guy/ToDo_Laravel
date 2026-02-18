<?php

namespace Tests\Feature\API;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Response;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_index_correct(): void
    {
        /** @var User $user */
        $user = User::factory()->create();
        Task::factory()->count(5)->create([
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)
            ->getJson('api/task');

        // $response->dump();

        $response->assertStatus(Response::HTTP_OK)
                    // 構造の検証
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'status',
                        'created_at',
                    ],
                ],
                'links',
                'meta',
                'status',
                'message',
            ])
                    // 中身の検証
            ->assertJsonCount(5, 'data');
    }

    public function test_task_can_store_corect(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $testTitle = 'Test Title';
        $testDescription = 'Test Description';
        $para = [
            'title' => $testTitle,
            'description' => $testDescription,
        ];

        $response = $this->actingAs($user)
            ->postJson('api/task', $para);

        $response->assertStatus(201);

        $this->assertDatabaseHas('tasks', [
            'user_id' => $user->id,
            'title' => $testTitle,
            'description' => $testDescription,
        ]);
    }

    public function test_task_can_show_correct(): void
    {
        /** @var User $user */
        $user = User::factory()->create();

        $testTitle = 'Test Title';
        $testDescription = 'Test Description';
        $task = Task::factory()->create([
            'user_id' => $user->id,
            'title' => $testTitle,
            'description' => $testDescription,
        ]);

        $response = $this->actingAs($user)
            ->getJson('api/task/'.$task->id);

        $response->assertStatus(200)
            ->assertJsonFragment([
                'id' => $task->id,
                'title' => $testTitle,
                'description' => $testDescription,
                'status' => '未完了',
            ]);
    }

    public function test_task_can_update_correct():void{
        /** @var User $user */
        $user = User::factory()->create();

        $task = Task::factory()->create([
            'user_id' => $user->id,
            'title' => 'Face',
            'description' => 'book',
        ]);

        $newDescription = 'Meta';
        $updateTask= [
            'description' => $newDescription,
        ];

        $response = $this->actingAs($user)
                    ->putJson('api/task/'.$task->id, $updateTask);
        
        $response->assertStatus(200);

        $this->assertDatabaseHas('tasks',[
                    'id' => $task->id,
                    'title' => 'Face',
                    'description' => $newDescription, 
                ]); 
    }

    public function test_task_can_delete_correct(): void
{
    /** @var User $user */
    $user = User::factory()->create();
    $task = Task::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)
                     ->deleteJson("api/task/{$task->id}");

    $response->assertStatus(200)
             ->assertJsonFragment(['message' => 'タスクを削除しました']);

    $this->assertDatabaseMissing('tasks', [
        'id' => $task->id
    ]);
}
}
