<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\Video;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolymorphicRelationsTest extends TestCase
{
    use RefreshDatabase; // Очищаем базу перед каждым тестом

    public function test_user_can_comment_and_like_posts_and_videos(): void
    {
        // 1. Создаем тестовые данные
        $user = User::factory()->create();
        $post = Post::factory()->create(['title' => 'Тестовый пост']);
        $video = Video::factory()->create(['title' => 'Тестовое видео']);

        // 2. Проверяем добавление комментариев через связи
        $postComment = $post->comments()->create([
            'user_id' => $user->id,
            'body' => 'Отличный пост!'
        ]);

        $videoComment = $video->comments()->create([
            'user_id' => $user->id,
            'body' => 'Крутое видео!'
        ]);

        // 3. Проверяем, что в базу записались короткие имена (Morph Map работает!)
        $this->assertDatabaseHas('comments', [
            'id' => $postComment->id,
            'commentable_type' => 'post', // Именно 'post', а не App\Models\Post
            'commentable_id' => $post->id
        ]);

        $this->assertDatabaseHas('comments', [
            'id' => $videoComment->id,
            'commentable_type' => 'video',
            'commentable_id' => $video->id
        ]);

        // 4. Проверяем обратную связь (MorphTo)
        $this->assertEquals($post->id, $postComment->commentable->id);
        $this->assertInstanceOf(Post::class, $postComment->commentable);

        // 5. Проверяем лайки (в том числе лайк на комментарий)
        $post->likes()->create(['user_id' => $user->id]);
        $postComment->likes()->create(['user_id' => $user->id]);

        $this->assertDatabaseHas('likes', [
            'likeable_type' => 'post',
            'likeable_id' => $post->id
        ]);

        $this->assertDatabaseHas('likes', [
            'likeable_type' => 'comment',
            'likeable_id' => $postComment->id
        ]);
    }
}
