<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // Соединение не указываем, так как по дефолту у нас стоит 'pgsql'
    protected $table = 'order_items';

    protected $fillable = [
        'order_item_id', 
        'meta'
    ];

    // Говорим Laravel автоматически превращать JSONB из базы в PHP-массив
    protected $casts = [
        'meta' => 'array',
    ];
}
