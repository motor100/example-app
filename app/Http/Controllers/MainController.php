<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Jobs\ProcessSimpleTask;

class MainController extends Controller
{
    /**
     * В этом случае редирект работает если пользователь прошел аутенификацию
     * 
     * Если нужно сделать редирект без аутенификации, то сообщите мне. Сделаю без нее.
     */
    public function link_redirect(Request $request, \App\Models\Link $model)
    {
        // $model это найденная модель \App\Models\Link. Поиск по id и user_id (global scope)
        // Если модель не найдена, то будет ошибка 404
        // Если пользователь не прошел аутенификацию, то будет ошибка 500

        $redirect = new \App\Classes\RedirectLink($request, $model);

        // Создаю модель с информацией о редиректе
        $redirect->save();

        return redirect($model->long_link);
    }

    public function callback()
    {
        // 1. Задаем исходный массив чисел
        $inputData = [1,2,3,4,5];    
    
        // 2. Вызываем глобальную функцию, передавая в неё замыкание (алгоритм)
        $processedData = processNumbers($inputData, function($num) {
            return $num * 5; // Наша инструкция: умножь каждое число на 5
        });

        // 3. Выводим результат в логи Laravel (storage/logs/laravel.log) для проверки
        info($processedData); 
        // В логе появится массив: [50, 100, 150]


        // Моя функция
        $prices = [100, 200, 300, 400, 500];

        /**
         * Первый параметр это массив $prices
         * Второй параметр это функция которую написал прям тут в момент вызова функции filterPrices()
         */

        $filteredPrice = filterPrices($prices, function($price) {
            return $price < 300 ? true : false;
        });

        info($filteredPrice); 
    }

    public function callback2()
    {
        // Массив с числами
        $numbers = [1, 2, 3, 4, 5];    

        $evenNumbers = filterArray($numbers, function($number) {

            // Для проверки четного числа использую остаток от деления. Если число четное, результат будет равен нулю
            return $number % 2 == 0; // Это сокращенная запись от ($number % 2) ? true : false 
        });

        // Вывожу результат в лог Laravel (storage/logs/laravel.log) для проверки
        info($evenNumbers); 
    }

    public function callback3()
    {   
        /**
         * Это выражение присваивает переменной $sayHello анонимную функцию function($name) { return "$greeting, $name!"; }
         * 
         * Похоже на функциональное выражение, но плюс еще переменная $greeting из родительской функции createGreeter()
         * $sayHello = function($name) { return $name; }
         */ 
        $sayHello = createGreeter("Привет");

        // Laravel dd() показывает что $sayHello это Closure($name)
        echo $sayHello("Алексей"); // VS Code подсказывает параметр $name при вызове функции $sayHello()
    }

    public function callback4()
    {
        $counter = createCounter();

        $counterB = createCounter();

        echo $counter();
        echo $counter();
        echo $counter();

        echo $counterB();
        echo $counterB();
    }

    public function callback5()
    {
        $numbers = [0,1,2,3,4,5,6,7,8,9];

        $filteredArray = filterArray($numbers, function($item) {
            return $item % 2 == 0;
        });

        info($filteredArray);
    
        // learning callback js
        // return view('rearning-callback');
    }

    public function closure6()
    {
        $numbers = [1,2,3,4,5,6,7,8,9,10];
    
        $isEven = createMultiplierCheck(2);

        info(filterArray($numbers, $isEven));

        $isDivisibleByThree = createMultiplierCheck(3);

        info(filterArray($numbers, $isDivisibleByThree));
    }

    public function polimorph()
    {
        // Подгружаем данные для дропдауна
        $posts = \App\Models\Post::select('id', 'title')->get();
        $videos = \App\Models\Video::select('id', 'title')->get();

        return view('polimorph', compact('posts', 'videos'));
    }

    public function polimorph_store(Request $request)
    {
        // 1. Первичная валидация структуры данных
        $request->validate([
            'body'   => 'required|string|max:1000',
            'target' => [
                'required', 
                'string', 
                // Регулярка проверяет, что строка строго формата "буквы-цифры" (например, post-12)
                'regex:/^[a-z]+-[0-9]+$/' 
            ],
        ]);

        // 2. Парсим составное значение
        /**
         * Когда мы слева от знака = пишем конструкцию [$type, $id], PHP понимает это так:
         * Возьми элемент с индексом 0 из вернувшегося массива и запиши его в переменную $type.
         * Возьми элемент с индексом 1 и запиши его в переменную $id.
         * 
         * Аналог старой конструкции
         * $parts = explode('-', $request->input('target'));
         * $type = $parts[0];
         * $id = $parts[1];
         */
        [$type, $id] = explode('-', $request->input('target'));

        // 3. Получаем класс модели из Morph Map
        $modelClass = \Illuminate\Database\Eloquent\Relations\Relation::getMorphedModel($type);

        // 4. Дополнительная строгая проверка безопасности
        if (!$modelClass || !$modelClass::where('id', $id)->exists()) {
            return back()->withErrors(['target' => 'Выбранная сущность не существует или не поддерживает комментирование.']);
        }

        // 5. Находим модель и создаем комментарий через связь
        $model = $modelClass::find($id);
        $model->comments()->create([
            'user_id' => \Illuminate\Support\Facades\Auth::id() ?? 1, // Заглушка, пока нет авторизации
            'body'    => $request->input('body'),
        ]);

        return back()->with('success', 'Комментарий успешно добавлен!');
    }

    public function worker()
    {
        /** 
         * 
         * Иммитация тяжелой задачи Job 3 секунды 
         */
        // Метод dispatch() по умолчанию отправляет задачу в очередь 'default'
        //ProcessSimpleTask::dispatch('Привет из фоновой очереди!');

        //return 'Задача добавлена в очередь!';
        
        /** 
         * Иммитация отправки письма
         * 
         */
        //\App\Jobs\SendWelcomeEmail::dispatch(\App\Models\User::first());

        /** 
         * Реальная отправка письма
         */
        \App\Jobs\SendEmail::dispatch(\App\Models\User::first());

    }
}
