<?php

namespace Tests\Unit;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    // use RefreshDatabase;

    public function test_it_can_create_a_post(): void
    {
        $user = User::factory()->create();

        $post = Post::create([
            'user_id' => $user->id,
            'description' => 'First post',
            'attachment' => 'uploads/test.png',
            'visibility' => true,
        ]);

        $this->assertDatabaseHas('post', [
            'id' => $post->id,
            'user_id' => $user->id,
            'description' => 'First post',
        ]);
    }

    public function test_it_can_read_a_post_with_user_relation(): void
    {
        $user = User::factory()->create();

        $post = Post::create([
            'user_id' => $user->id,
            'description' => 'Readable post',
            'attachment' => 'uploads/read.png',
            'visibility' => false,
        ]);

        $loadedPost = Post::with('user')->findOrFail($post->id);

        $this->assertSame('Readable post', $loadedPost->description);
        $this->assertSame($user->id, $loadedPost->user->id);
    }

    public function test_it_can_update_a_post(): void
    {
        $user = User::factory()->create();

        $post = Post::create([
            'user_id' => $user->id,
            'description' => 'Old description',
            'attachment' => 'uploads/old.png',
            'visibility' => true,
        ]);

        $post->update([
            'description' => 'Updated description',
            'visibility' => false,
        ]);

        $this->assertDatabaseHas('post', [
            'id' => $post->id,
            'description' => 'Updated description',
            'visibility' => 0,
        ]);
    }

    public function test_it_can_delete_a_post(): void
    {
        $user = User::factory()->create();

        $post = Post::create([
            'user_id' => $user->id,
            'description' => 'Delete me',
            'attachment' => 'uploads/delete.png',
            'visibility' => true,
        ]);

        $post->delete();

        $this->assertDatabaseMissing('post', [
            'id' => $post->id,
        ]);
    }
}
