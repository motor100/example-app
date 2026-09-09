<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostgreController extends Controller
{
    /**
     * Поскольку мы указали $casts = ['meta' => 'array'] в модели OrderItem, Laravel позволяет писать невероятно красивый и лаконичный код через стрелочную нотацию ->. Тебе больше не нужно писать сырой SQL!
     * 
     *  Оператор ->> вытаскивает значение ключа как текст, а ::numeric или ::int приводит его к числу прямо в запросе. Никаких JOIN-ов!
     */
    public function without_join()
    {
        $items = \App\Models\OrderItem::query()
            //->where('meta->_qty', '>', 2)
            //->where('meta->_line_total', '>', 5000)
            ->whereRaw("(meta->>'_qty')::int > 2")
            ->whereRaw("(meta->>'_line_total')::numeric > 5000.00")
            ->get();

        dd($items);
    }

}
