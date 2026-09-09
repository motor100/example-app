<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WpOrderItemMeta extends Model
{
    // ⚠️ Самое главное: указываем Laravel читать данные из старой MySQL
    protected $connection = 'mysql_wp'; 
    
    // Указываем точное имя таблицы (с твоим префиксом)
    protected $table = 'cms_wp_woocommerce_order_itemmeta'; 
    
    // Так как в WP первичный ключ называется meta_id
    protected $primaryKey = 'meta_id'; 
    
    // В WP нет ларавелевских колонок created_at и updated_at
    public $timestamps = false; 
}
