<?php

namespace App\Jobs;

use App\Mail\WelcomeUserMail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;
    public bool $deleteWhenMissingModels = true;

    public function __construct(
        public User $user
    ) {}

    public function handle(): void
    {
        // Отправляем письмо на email пользователя
        // Важно: используем send(), а не queue(), так как мы уже внутри фоновой задачи
        Mail::to($this->user->email)->send(new WelcomeUserMail($this->user));

        Log::info("Письмо успешно отправлено на {$this->user->email}");
    }

    public function failed(?Throwable $exception): void
    {
        // Если SMTP-сервер упадет или выдаст ошибку авторизации, сработает этот метод
        Log::error("Не удалось отправить письмо пользователю ID: {$this->user->id}", [
            'email' => $this->user->email,
            'error' => $exception?->getMessage(),
        ]);
    }
}
