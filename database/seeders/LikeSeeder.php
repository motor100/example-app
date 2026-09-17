<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Отключаем проверку внешних ключей, чтобы truncate() не ругался на связи
        Schema::disableForeignKeyConstraints();
        DB::table('users')->truncate();
        DB::table('likes')->truncate();
        DB::table('videos')->truncate();
        DB::table('comments')->truncate();
        DB::table('posts')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Создаем 5 постов
        \App\Models\Post::factory()->count(5)->create();

        // 2. Теперь создаем 5 видео
        \App\Models\Video::factory()->count(5)->create();

        // 3. Теперь создаем 5 комментариев
        \App\Models\Comment::factory()->count(10)->create();

        // 4. Теперь создаем 3 лайка
        \App\Models\Like::factory()->count(3)->create();
    }
}
