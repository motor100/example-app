<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;

class RedisController extends Controller
{
    public function start() {
        // Читаем ключ, который записал Go
        $name = Redis::get('user:1');

        echo "Из Redis получено имя: " . $name; // Выведет: Аня
    }
}
