<?php

namespace App\Providers;

use App\Contracts\PbxBlacklistGateway;
use App\Services\Pbx\VicidialPbxBlacklistGateway;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PbxBlacklistGateway::class, VicidialPbxBlacklistGateway::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Blade::if('permission', function (string $permission) {
            return auth()->check()
                && auth()->user()->hasPermission($permission);
        });

    }
}
