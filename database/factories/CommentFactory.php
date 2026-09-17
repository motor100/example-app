<?php

namespace Database\Factories;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Video;
use App\Models\Post;
use Illuminate\Support\Str;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Случайно выбираем тип сущности ('post' или 'video')
        $commentableType = fake()->randomElement(['post', 'video']);

        // 2. Логика определения ID
        $commentableId = function () use ($commentableType) {
            if ($commentableType === 'video') {
                // Пытаемся взять существующее видео, если нет — создаем новое и берем его ID
                return Video::inRandomOrder()->first()?->id ?? Video::factory()->create()->id;
            }
            
            // То же самое для поста
            return Post::inRandomOrder()->first()?->id ?? Post::factory()->create()->id;
        };

        return [
            'body' => Str::title(rtrim(fake()->sentence(4), '.')),
            'commentable_type' => $commentableType, // Теперь тут строка 'post' или 'video'
            'commentable_id' => $commentableId,     // Laravel выполнит замыкание и получит ID

            'user_id' => function () {
                // Пытаемся взять существующего юзера, иначе создаем нового
                return User::inRandomOrder()->first()?->id ?? User::factory()->create()->id;
            },
        ];
    }
}
