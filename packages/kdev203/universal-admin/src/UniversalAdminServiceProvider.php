<?php

namespace Kdev203\UniversalAdmin;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Kdev203\UniversalAdmin\Console\Commands\CreateAdminCommand;
use Kdev203\UniversalAdmin\Http\Middleware\Authenticate;

class UniversalAdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/universal-admin.php', 'universal-admin');
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('universal-admin.auth', Authenticate::class);

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'universal-admin');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateAdminCommand::class,
            ]);

            $this->publishes([
                __DIR__ . '/../config/universal-admin.php' => config_path('universal-admin.php'),
            ], 'universal-admin-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/universal-admin'),
            ], 'universal-admin-views');

            $this->publishes([
                __DIR__ . '/../public' => public_path('vendor/universal-admin'),
            ], 'universal-admin-assets');
        }
    }
}