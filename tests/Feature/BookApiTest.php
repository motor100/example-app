<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;
use App\Models\Category;

class BookApiTest extends TestCase
{
    use RefreshDatabase; // База данных автоматически очищается после каждого теста

    /** @test */
    public function test_it_can_list_all_books()
    {
        // 1. Создаем одну категорию
        $category = Category::factory()->create();

        // 2. Создаем ОДНУ книгу с уникальным названием
        $book = Book::factory()->recycle($category)->create([
            'title' => 'Уникальное Название Для Теста',
            'author' => 'Author unique',
            'description' => 'Description unique',
        ]);

        // 2. Делаем GET-запрос на список книг
        $response = $this->getJson('/api/books');

        // 3. Проверяем, что вернулся статус 200 и правильная структура JSON
        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'title', 'author', 'description', 'created_at']
                     ]
                 ])
                 // Проверяем, что наша книга точно есть в выданном списке
                ->assertJsonFragment([
                    'title' => 'Уникальное Название Для Теста',
                    'author' => 'Author unique',
                    'description' => 'Description unique',
                ]);
    }

    /** @test */
    public function test_it_can_create_a_book()
    {
        // 1. Создаем ОДНУ тестовую категорию в базе данных
        $category = Category::factory()->create();

        // 1. Подготавливаем данные для новой книги
        $data = [
            'category_id' => $category->id,
            'title' => 'Чистый код',
            'author' => 'Роберт Мартин',
            'description' => 'Руководство по созданию хорошего кода.',
        ];

        // 2. Отправляем POST-запрос
        $response = $this->postJson('/api/books', $data);

        // ВЫВЕДЕТ ОШИБКИ В КОНСОЛЬ: вы увидите, какого поля не хватает
        $response->dump(); 

        // 3. Проверяем статус 201 (Created) и возвращенные данные
        $response->assertStatus(201);

        // 4. Проверяем, что книга реально записалась в базу данных
        $this->assertDatabaseHas('books', $data);
    }

    /** @test */
    public function test_it_can_show_a_specific_book()
    {
        // 1. Создаем конкретную книгу
        $book = Book::factory()->create();

        // 2. Делаем запрос на получение этой книги по id
        $response = $this->getJson("/api/books/{$book->id}");

        // 3. Проверяем успешный статус и совпадение id
        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $book->id)
                 ->assertJsonPath('data.title', $book->title);
    }

    /** @test */
    public function test_it_can_update_a_book()
    {
        // 1. Создаем книгу, которую будем менять
        $book = Book::factory()->create([
            'title' => 'Старое название'
        ]);

        // 2. Новые данные для обновления
        $updatedData = [
            'title' => 'Новое название',
            'author' => $book->author, // оставляем прежнего автора
        ];

        // 3. Отправляем PUT-запрос
        $response = $this->putJson("/api/books/{$book->id}", $updatedData);

        // 4. Проверяем статус 200 и новые данные в ответе и в БД
        $response->assertStatus(201);
        
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Новое название'
        ]);
    }

    /** @test */
    public function test_it_can_delete_a_book()
    {
        // 1. Создаем книгу для удаления
        $book = Book::factory()->create();

        // 2. Отправляем DELETE-запрос
        $response = $this->deleteJson("/api/books/{$book->id}");

        // 3. Проверяем статус 200 или 204 (в зависимости от твоей логики)
        $response->assertStatus(204); // Или 200, если возвращаешь сообщение

        // 4. Проверяем, что книги больше нет в базе данных
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_it_returns_validation_errors_if_required_fields_are_missing()
    {
        // Отправляем абсолютно пустой запрос
        $response = $this->postJson('/api/books', []);

        // Ожидаем, что API вернет статус 422 и укажет на конкретные ошибки
        $response->assertStatus(422)
                ->assertJsonValidationErrors(['title', 'category_id']); 
                // (впишите сюда свои required-поля)
    }
}
