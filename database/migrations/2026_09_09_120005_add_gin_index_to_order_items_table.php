<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Создаем инвертированный индекс jsonb_path_ops, который идеально подходит для поиска по парам ключ-значение
        DB::statement('CREATE INDEX order_items_meta_gin_idx ON order_items USING gin (meta jsonb_path_ops);');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX order_items_meta_gin_idx;');
    }

};
