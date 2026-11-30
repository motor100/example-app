<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use App\Jobs\SendEmail;
use App\Models\User;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Для теста ставим everyMinute(), а на реальном сервере — dailyAt('10:00')
Schedule::call(function () {
    $user = User::first();

    if ($user) {
        // Планировщик не отправляет письмо сам, а кладет Job в очередь
        SendEmail::dispatch($user);
    }
})->everyMinute()->name('send-daily-welcome-email')->withoutOverlapping();

// Метод withoutOverlapping() защищает от наложения задач, если предыдущий запуск еще не завершился

