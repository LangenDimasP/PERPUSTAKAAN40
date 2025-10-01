<?php

namespace App\Providers;

use App\Http\Middleware\CheckUserVerification;
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Http\Kernel;

class MiddlewareServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app['router']->aliasMiddleware('verified.user', CheckUserVerification::class);
    }
}