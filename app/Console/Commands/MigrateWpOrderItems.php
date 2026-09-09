<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WpOrderItemMeta;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class MigrateWpOrderItems extends Command
{
    // Название команды для запуска в консоли
    protected $signature = 'wp:migrate-order-items';

    // Описание команды
    protected $description = 'Миграция мета-данных WooCommerce из MySQL EAV в PostgreSQL JSONB';

    public function handle()
    {
        $this->info('Старт миграции данных...');

        // 1. Используем lazy() или chunk(), чтобы не перегружать оперативную память (RAM).
        // Группируем данные в MySQL по order_item_id, чтобы обрабатывать свойства одной позиции за раз.
        $groupedItems = DB::connection('mysql_wp')
            ->table('cms_wp_woocommerce_order_itemmeta')
            ->select('order_item_id')
            ->groupBy('order_item_id')
            ->orderBy('order_item_id')
            ->lazy(1000); // Берем по 1000 уникальных позиций за раз

        $bar = $this->output->createProgressBar();
        $bar->start();

        foreach ($groupedItems as $item) {
            // 2. Вытаскиваем все мета-поля для конкретного order_item_id
            $metas = DB::connection('mysql_wp')
                ->table('cms_wp_woocommerce_order_itemmeta')
                ->where('order_item_id', $item->order_item_id)
                ->get();

            $jsonMeta = [];

            foreach ($metas as $meta) {
                $value = $meta->meta_value;

                // 3. ТРАНСФОРМАЦИЯ: Проверяем, не сериализован ли массив (PHP serialize)
                if ($this->isSerialized($value)) {
                    // Разворачиваем PHP-сериализацию в обычный массив
                    $value = @unserialize($value); 
                } 
                // Приводим числовые строки к нормальным типам данных для JSON
                elseif (is_numeric($value)) {
                    $value = $value == (int)$value ? (int)$value : (float)$value;
                }

                // Записываем ключ и очищенное значение в наш будущий JSON
                $jsonMeta[$meta->meta_key] = $value;
            }

            // 4. ЗАПИСЬ: Сохраняем готовую строку в PostgreSQL
            // Используем updateOrCreate, чтобы скрипт можно было запускать повторно без дубликатов
            OrderItem::updateOrCreate(
                ['order_item_id' => $item->order_item_id],
                ['meta' => $jsonMeta]
            );

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Миграция успешно завершена!');
    }

    /**
     * Простая проверка, являются ли данные сериализованной PHP-строкой
     */
    private function isSerialized(string $data): bool
    {
        if (!is_string($data)) {
            return false;
        }
        $data = trim($data);
        if ('N;' === $data) {
            return true;
        }
        if (!preg_match('/^([adObis]):/', $data, $badions)) {
            return false;
        }
        switch ($badions[1]) {
            case 'a': case 'O': case 's':
                if (preg_match("/^{$badions[1]}:[0-9]+:.*[;}]\$/s", $data)) {
                    return true;
                }
                break;
            case 'b': case 'i': case 'd':
                if (preg_match("/^{$badions[1]}:[0-9.E-]+;\$/", $data)) {
                    return true;
                }
                break;
        }
        return false;
    }
}
