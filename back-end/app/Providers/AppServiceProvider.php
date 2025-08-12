<?php

namespace App\Providers;

use App\Services\Contracts\PaymentServiceInterface;
use App\Services\PaystackService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerInterfaces();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    private function registerInterfaces()
    {
        $this->app->bind(PaymentServiceInterface::class, PaystackService::class);
    }
}
