<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Exception;
use Throwable;

class SendWelcomeEmail implements ShouldQueue
{
    use Queueable;

    // Количество попыток до окончательного падения задачи
    public int $tries = 3;

    // Пауза в секундах между повторными попытками
    public int $backoff = 5;

    // Передаем Eloquent-модель прямо в конструктор
    public function __construct(
        public User $user
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Модель $this->user уже автоматически подгружена из БД по её ID
        Log::info("Начинаем отправку письма пользователю: {$this->user->email}");

        // Имитируем критическую ошибку (например, упал почтовый сервер)
        throw new Exception('SMTP-сервер не отвечает');
    }

    // Этот метод вызовется автоматически, когда все 3 попытки провалятся
    public function failed(?Throwable $exception): void
    {
        Log::error("Задача SendWelcomeEmail окончательно упала для пользователя ID: {$this->user->id}", [
            'email' => $this->user->email,
            'error_message' => $exception?->getMessage(),
        ]);
    }
}
