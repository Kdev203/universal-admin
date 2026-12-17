<?php

namespace Kdev203\UniversalAdmin;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Queue\Events\JobExceptionOccurred;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Kdev203\UniversalAdmin\Console\Commands\CreateAdminCommand;
use Kdev203\UniversalAdmin\Console\Commands\SyncPermissionsCommand;
use Kdev203\UniversalAdmin\Http\Middleware\Authenticate;
use Kdev203\UniversalAdmin\Http\Middleware\EnsureAdminAccess;
use Kdev203\UniversalAdmin\Models\EmailTemplate;
use Kdev203\UniversalAdmin\Models\Setting;
use Kdev203\UniversalAdmin\Observers\ModelActivityObserver;
use Kdev203\UniversalAdmin\Support\EmailLogger;
use Kdev203\UniversalAdmin\Support\Notifier;
use Kdev203\UniversalAdmin\Support\Settings;

class UniversalAdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/universal-admin.php', 'universal-admin');
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('universal-admin.auth', Authenticate::class);
        $router->aliasMiddleware('universal-admin.access', EnsureAdminAccess::class);

        // Super Admin ko har ability automatically milti hai
        Gate::before(function ($user, string $ability) {
            return method_exists($user, 'hasRole')
                && $user->hasRole(config('universal-admin.super_admin_role'))
                    ? true
                    : null;
        });

        // Saari providers boot hone ke baad: saved settings lagao, activity logging aur notification hooks chalu karo
        $this->app->booted(function () {
            Settings::apply();
            $this->registerActivityLogging();
            $this->registerNotificationHooks();
        });

        $this->registerMailHooks();

        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'universal-admin');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        if ($this->app->runningInConsole()) {
            $this->commands([
                CreateAdminCommand::class,
                SyncPermissionsCommand::class,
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

    /** Email on/off + har mail ka log (sent / failed / blocked) */
    private function registerMailHooks(): void
    {
        Event::listen(MessageSending::class, function (MessageSending $event) {
            if (! Settings::bool('mail_enabled')) {
                EmailLogger::blocked($event);

                return false; // false return = mail cancel
            }

            EmailLogger::sending($event);

            return null;
        });

        Event::listen(MessageSent::class, fn (MessageSent $event) => EmailLogger::sent($event));

        // Queue job fail ho ya request/command khatam ho jaye, to adhoori mails failed mark hongi
        Event::listen(
            [JobFailed::class, JobExceptionOccurred::class],
            fn ($event) => EmailLogger::failPending($event->exception)
        );

        $this->app->terminating(fn () => EmailLogger::failPending());
    }

    private function registerActivityLogging(): void
    {
        $userModel = config('auth.providers.users.model');

        if ($userModel && class_exists($userModel)) {
            $this->observe($userModel, new ModelActivityObserver('User', 'name', ['password']));
        }

        $this->observe(Setting::class, new ModelActivityObserver('Setting', 'key'));
        $this->observe(EmailTemplate::class, new ModelActivityObserver('Email template', 'name', ['body']));
    }

    /** Naya user bane to baaki admins ko notification */
    private function registerNotificationHooks(): void
    {
        $userModel = config('auth.providers.users.model');

        if ($userModel && class_exists($userModel)) {
            $userModel::created(function ($user) {
                Notifier::toAdmins(
                    'New user created',
                    "{$user->name} ({$user->email}) was added.",
                    route('universal-admin.users.edit', $user->getKey(), false),
                    'info'
                );
            });
        }
    }

    private function observe(string $modelClass, ModelActivityObserver $observer): void
    {
        $modelClass::created(fn ($model) => $observer->created($model));
        $modelClass::updated(fn ($model) => $observer->updated($model));
        $modelClass::deleted(fn ($model) => $observer->deleted($model));
    }
}