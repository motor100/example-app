<?php

namespace Database\Factories;

use App\Models\Like;
use App\Models\Video;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Like>
 */
class LikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Случайно выбираем тип сущности
        $likeableType = fake()->randomElement(['post', 'video', 'comment']);

        // 2. Логика определения ID
        $likeableId = function () use ($likeableType) {
            if ($likeableType === 'video') {
                // Пытаемся взять существующее видео, если нет — создаем новое и берем его ID
                return Video::inRandomOrder()->first()?->id ?? Video::factory()->create()->id;
            } elseif ($likeableType === 'post') {
                return Post::inRandomOrder()->first()?->id ?? Post::factory()->create()->id;
            } else {
                // Вариант без ->id тоже работает
                return Comment::inRandomOrder()->first()?->id ?? Comment::factory();
            }
            
        };
    
        return [
            'likeable_type' => $likeableType, // Теперь тут строка
            'likeable_id' => $likeableId,     // Laravel выполнит замыкание и получит ID

            'user_id' => function () {
                // Пытаемся взять существующего юзера, иначе создаем нового
                return User::inRandomOrder()->first()?->id ?? User::factory()->create()->id;
            },
        ];
    }
}
