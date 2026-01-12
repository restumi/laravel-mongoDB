<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Repositories\HobbyRepositories;

class HobbyControllerTest extends TestCase
{
    public function test_index_returns_list_of_hobbies(): void
    {
        $hobbies = [
            ['id' => '1', 'name' => 'Guitar', 'description' => 'Playing guitar']
        ];

        $repo = $this->createMock(HobbyRepositories::class);
        $repo->method('getAllHobbies')->willReturn($hobbies);

        $this->app->instance(HobbyRepositories::class, $repo);

        $response = $this->getJson('/api/hobbies');

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'List of hobbies',
                'hobbies' => $hobbies
            ]);
    }

    public function test_store_calls_create_and_returns_201(): void
    {
        $input = ['name' => 'Guitar', 'description' => 'Playing guitar'];
        $created = ['id' => '1', 'name' => 'Guitar', 'description' => 'Playing guitar'];

        $repo = $this->createMock(HobbyRepositories::class);
        $repo->expects($this->once())->method('create')->with($input)->willReturn((object)$created);

        $this->app->instance(HobbyRepositories::class, $repo);

        $response = $this->postJson('/api/hobbies', $input);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Hobby created successfully',
                'hobby' => $created
            ]);
    }

    public function test_update_calls_update_and_returns_200(): void
    {
        $id = '1';
        $input = ['name' => 'Piano', 'description' => 'Playing piano'];
        $updated = ['id' => $id, 'name' => 'Piano', 'description' => 'Playing piano'];

        $repo = $this->createMock(HobbyRepositories::class);
        $repo->expects($this->once())->method('update')->with($id, $input)->willReturn((object)$updated);

        $this->app->instance(HobbyRepositories::class, $repo);

        $response = $this->putJson("/api/hobbies/{$id}", $input);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Hobby updated successfully',
                'hobby' => $updated
            ]);
    }

    public function test_destroy_calls_delete_and_returns_200(): void
    {
        $id = '1';

        $repo = $this->createMock(HobbyRepositories::class);
        $repo->expects($this->once())->method('delete')->with($id)->willReturn(true);

        $this->app->instance(HobbyRepositories::class, $repo);

        $response = $this->deleteJson("/api/hobbies/{$id}");

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Hobby deleted successfully'
            ]);
    }
}
