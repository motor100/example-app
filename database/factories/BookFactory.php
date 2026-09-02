<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        /*
        // 1. Пытаемся найти ОДНУ случайную категорию в базе
        $randomCategory = Category::inRandomOrder()->first();

        // 2. Проверяем: если категория нашлась — берем её ID
        if ($randomCategory) {
            $categoryId = $randomCategory->id;
        } else {
            // 3. Если база пуста (категорий нет), создаем новую категорию через фабрику
            $newCategory = Category::factory()->create();
            $categoryId = $newCategory->id;
        }
        */

        return [
            'title'       => Str::title(rtrim(fake()->sentence(4), '.')),
            'author'      => fake()->name(),
            'image'       => fake()->imageUrl(),
            'description' => fake()->text(),
            //'category_id' => $categoryId,

            /**
             * Оператор ?? (Null-coalescing) работает как развилка. Он смотрит на то, что получилось слева от него.Если слева получилось не-null значение (например, 5), он берет его и игнорирует всё, что написано справа.Если слева получился null, он переключается на правую часть и выполняет её.
             * 
             * 
            */
            /**
             * Как бы это выглядело через обычный if else
             * if ($randomCategory !== null) {
             *      // Если нашли — берем её ID
             *       return $randomCategory->id; 
             *  } else {
             *     // Если получили null (ничего не нашли) — возвращаем фабрику
             *    return Category::factory(); 
             * }
             */

            // Передаем замыкание (Closure). Laravel выполнит его в нужный момент теста

            'category_id' => function () {
                // Ищем случайную категорию (например, если мы её создали в начале теста)
                // Иначе — просто возвращаем фабрику. Laravel сам её создаст!
                return Category::inRandomOrder()->first()?->id ?? Category::factory();
            },


        ];
    }
}
