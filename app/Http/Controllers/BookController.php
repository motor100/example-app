<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexBookRequest;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
//use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redis;

class BookController extends Controller
{
    /**
     * Подсказка по методам
     * GET /api/books (список)
     * POST /api/books (создание)
     * GET /api/books/{id} (просмотр одной)
     * PUT/PATCH /api/books/{id} (обновление)
     * DELETE /api/books/{id} (удаление)
     */

    /**
     * Display a listing of the resource.
     */
    public function index(IndexBookRequest $request)
    {
        //$books = Book::all(); // Метод all() без связи через отношения

        // Метод with(['category']) делает "жадную загрузку"
        // Вместо сотен запросов Laravel сделает всего ДВА: один за книгами, второй за всеми нужными категориями сразу!
        // $books = Book::with('category')->get(); // Получить все записи
        //$books = Book::with('category')->paginate(2);

        // Эти фильтрации сейчас не нужны, т.к. добавлена валидация IndexBookRequest
        // Фильтрация
        
        $perPage = intval($request->query('per_page', 15));
        
        /*
        if ($perPage > 100) {
            $perPage = 100; 
        }

        if ($perPage < 1) {
            $perPage = 1;
        }
        */

        // 1. Вместо ->get() или ->paginate() начинаем строить запрос через ::query()
        /**
         * С with(['category']) Laravel делает ровно 2 запроса: SELECT * FROM books и SELECT * FROM categories WHERE id IN (...). 
         * Нагрузка на базу падает до минимума
         */

        $query = Book::with(['category']);

        // 2. Фильтр по автору: если в GET-запросе есть ?author=..., применяем условие

        /** 
         * Эта конструкция во много раз лучше, чем классические громоздкие if ($request->has(...)). 
         * Метод when() выполняет замыкание (callback) только тогда, когда первый параметр возвращает true (то есть когда в GET-запросе реально прислали этот фильтр). 
         * Если параметра нет, Laravel просто пропускает этот кусок, не ломая цепочку SQL-запроса
        */
        $query->when($request->query('author'), function ($q, $author) {
            // 1. Сначала «обезвреживаем» спецсимволы
            // Сначала экранируем сам бэкслеш, затем процент, затем подчеркивание
            $safeAuthor = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $author);

            return $q->where('author', 'like', "%{$safeAuthor}%");
        });

        // 3. Поиск по названию: если в GET-запросе есть ?search=..., ищем по title
        $query->when($request->query('search'), function ($q, $search) {
            // 1. Сначала «обезвреживаем» спецсимволы
            // Сначала экранируем сам бэкслеш, затем процент, затем подчеркивание
            $safeSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);

            // 2. Передаем в LIKE уже очищенную строку
            return $q->where('title', 'like', "%{$safeSearch}%");
        });

        // 4. Фильтр по ID категории: если прислали ?category_id=...
        $query->when($request->query('category_id'), function ($q, $categoryId) {
            return $q->where('category_id', $categoryId);
        });

        // 5. В самом конце выполняем пагинацию на основе собранного запроса
        $books = $query->paginate($perPage);

        /*
        return response()->json([
                    'success' => true,
                    'data' => $books
                ], 200);
        */
                
        // Заменяю стандартый ответ на BookResource
        return BookResource::collection($books);
    }

    /**
     * Store a newly created resource in storage.
     * 
     * StoreBookRequest при создании поля обычно обязательны
     */
    public function store(StoreBookRequest $request)
    {
        // 1. Берем только валидированные данные
        $validated = $request->validated();
        
        // 2. Извлекаем объект загруженного файла
        /** @var \Illuminate\Http\UploadedFile $file */
        $file = $request->file('image');

        // 3. Сохраняем файл на диск с уникальным именем. Даже если загрузить один и тот же файл несколько раз - имя загруженного файла будет уникальное
        // Вернет полный путь относительно диска 'public'
        $sourcePath = Storage::disk('public')->putFile('covers/originals', $file);

        // 5. Подменяем в массиве $validated объект файла на текстовое имя файла для БД. 
        // Не создаем новый ключ, например $validated['new_image'], а именно подменяем. Потому что далее идет Book::create($validated) и в БД нет поля 'new_image'
        $validated['image'] = $sourcePath;

        // Поле status запишется как 'processing' автоматически на уровне БД благодаря default() в миграции,
        // но мы можем явно это контролировать, если нужно.
        $validated['status'] = 'processing';

        // 6. Создаем запись в базе данных PostgreSQL
        $book = Book::create($validated);

        // 7. Формируем структуру данных для микросервиса Go
        $taskData = [
            'book_id'     => $book->id,
            'source_path' => $sourcePath, // Передаем путь относительно папки storage/app/public/
        ];

        // 8. Пушим задачу в Redis в список (очередь) под названием 'image_processing_queue'
        // Запомни: Redis принимает только строки, поэтому обязательно кодируем массив в JSON!
        // Запомнил. Там только пара ключ-значение. Только цифры и строки, и никаких этих ваших басурманских массивов!
        Redis::rpush('image_processing_queue', json_encode($taskData));

        // 9. Возвращаем клиенту ответ через BookResource (прослойка между контроллером и JSON ответом клиенту)
        return (new BookResource($book))
                    ->response()
                    ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        // Заменяю стандартый ответ на BookResource
        /*
        return response()->json([
                    'success' => true,
                    'data' => $book
                ], 200);
        */
        return (new BookResource($book));
    }

    /**
     * Update the specified resource in storage.
     * 
     * UpdateBookRequest при обновлении поля обычно необязательны
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        $validated = $request->validated();
        // Laravel возвращает массив только тех полей, которые прошли валидацию

        // Мой обычный способ заполнения полей для создания/обновления модели
        /*
        $book->update([
            // Тут еще нужно заполнить 'category_id'
            'title' => $validated['title'],
            'image' => $validated['image'],
            'description' => $validated['description'],
        ]);
        */

        // Новый и улучшенный способ заполнения полей для создания/обновления модели
        /**
         * Важное правило
         * $validated должен быть отвалидирован через Request или $request->validate()
         */

        $book->update($validated);

        // Заменяю стандартый ответ на BookResource
        /*
        return response()->json([
                    'success' => true,
                    //'data' => 'model was updated'
                    'data' => $book
                ], 201); // status 201 Created 
        */
        return (new BookResource($book))
                    ->response()
                    ->setStatusCode(201);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json(null, 204);
    }
}
