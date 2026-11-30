<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessSimpleTask implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $message
    )
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Имитируем тяжелую работу (3 секунды)
        sleep(3);

        // Записываем результат в storage/logs/laravel.log
        Log::info('Это тестовая задача Job. Задача успешно выполнена! Сообщение: ' . $this->message);
    }
}
