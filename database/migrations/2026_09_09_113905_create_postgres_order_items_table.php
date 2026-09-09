<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id(); // Стандартный id для Laravel
            
            // Уникальный ID позиции, так как теперь запись строго одна.
            // И на него автоматически наложится индекс за счет unique()
            $table->unsignedBigInteger('order_item_id')->unique(); 
            
            // Наш заветный JSONB, объединяющий все ключи и значения
            $table->jsonb('meta'); 
            
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
