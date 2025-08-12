<?php

namespace App\Providers;

use App\Events\BadgeUnlocked;
use App\Listeners\ProcessCashback;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        BadgeUnlocked::class => [
            ProcessCashback::class
        ]
    ];

    public function boot(): void
    {
        //
    }
}
