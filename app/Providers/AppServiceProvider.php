<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Настраиваем лимитер с именем "api"
        RateLimiter::for('api', function (Request $request) {
            // Разрешаем 10 запросов в минуту для конкретного IP-адреса
            return Limit::perMinute(10)->by($request->ip());
        });

        // Принудительно заставляем Laravel использовать короткие имена в базе данных
        Relation::morphMap([
            'post'    => \App\Models\Post::class,
            'video'   => \App\Models\Video::class,
            'comment' => \App\Models\Comment::class,
        ]);
    }
}
