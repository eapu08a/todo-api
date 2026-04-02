<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_empty_tasks_list(): void
    {
        $response = $this->getJson('/tasks');

        $response->assertStatus(200)
            ->assertJson([]);
    }

    public function test_can_create_task(): void
    {
        $taskData = [
            'title' => 'Тестовая задача',
            'description' => 'Описание тестовой задачи',
            'status' => 'pending'
        ];

        $response = $this->postJson('/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson([
                'title' => 'Тестовая задача',
                'description' => 'Описание тестовой задачи',
                'status' => 'pending'
            ]);

        $this->assertDatabaseHas('tasks', $taskData);
    }

    public function test_cannot_create_task_without_title(): void
    {
        $response = $this->postJson('/tasks', [
            'description' => 'Описание без заголовка'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_cannot_create_task_with_invalid_status(): void
    {
        $response = $this->postJson('/tasks', [
            'title' => 'Задача',
            'status' => 'invalid_status'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    public function test_cannot_create_task_with_empty_title(): void
    {
        $response = $this->postJson('/tasks', [
            'title' => '',
            'description' => 'Описание'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_can_create_task_with_only_title(): void
    {
        $response = $this->postJson('/tasks', [
            'title' => 'Минимальная задача'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'title' => 'Минимальная задача',
                'description' => null,
                'status' => 'pending'
            ]);
    }

    public function test_can_get_all_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_can_get_single_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Уникальная задача'
        ]);

        $response = $this->getJson("/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $task->id,
                'title' => 'Уникальная задача'
            ]);
    }

    public function test_returns_404_for_non_existent_task(): void
    {
        $response = $this->getJson('/tasks/999');

        $response->assertStatus(404)
            ->assertJson(['error' => 'Task not found']);
    }

    public function test_can_update_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Старый заголовок',
            'status' => 'pending'
        ]);

        $response = $this->putJson("/tasks/{$task->id}", [
            'title' => 'Новый заголовок',
            'status' => 'completed'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'id' => $task->id,
                'title' => 'Новый заголовок',
                'status' => 'completed'
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Новый заголовок',
            'status' => 'completed'
        ]);
    }

    public function test_can_partially_update_task(): void
    {
        $task = Task::factory()->create([
            'title' => 'Оригинальный заголовок',
            'description' => 'Оригинальное описание',
            'status' => 'pending'
        ]);

        $response = $this->putJson("/tasks/{$task->id}", [
            'status' => 'in_progress'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'id' => $task->id,
                'title' => 'Оригинальный заголовок',
                'description' => 'Оригинальное описание',
                'status' => 'in_progress'
            ]);
    }

    public function test_returns_404_when_updating_non_existent_task(): void
    {
        $response = $this->putJson('/tasks/999', [
            'title' => 'Новый заголовок'
        ]);

        $response->assertStatus(404)
            ->assertJson(['error' => 'Task not found']);
    }

    public function test_returns_422_when_updating_with_invalid_data(): void
    {
        $task = Task::factory()->create();

        $response = $this->putJson("/tasks/{$task->id}", [
            'title' => '' // Пустой заголовок
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Task deleted successfully']);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_returns_404_when_deleting_non_existent_task(): void
    {
        $response = $this->deleteJson('/tasks/999');

        $response->assertStatus(404)
            ->assertJson(['error' => 'Task not found']);
    }
}
