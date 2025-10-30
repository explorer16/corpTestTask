<?php

namespace App\Providers;

use App\Repositories\Eloquent\CodeRepository;
use App\Repositories\Interfaces\CodeRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CodeRepositoryInterface::class, CodeRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
