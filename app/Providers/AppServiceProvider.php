<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Console\Seeds\SeedCommand;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Console\KeyGenerateCommand;
use Illuminate\Queue\Console\ClearCommand as QueueClearCommand;
use Illuminate\Queue\Console\FlushFailedCommand;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Laravel\Telescope\TelescopeServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerTelescope();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->prohibitDestructiveCommands();
        $this->enableStrictModels();
    }

    /**
     * Throw on lazy loading, discarded attributes and missing attributes
     * everywhere except production.
     */
    private function enableStrictModels(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
    }

    /**
     * Prohibit commands that destroy data from running in production.
     *
     * Covers db:wipe, migrate:fresh, migrate:refresh, migrate:reset,
     * migrate:rollback, db:seed, key:generate, queue:clear and queue:flush.
     */
    private function prohibitDestructiveCommands(): void
    {
        $isProduction = $this->app->isProduction();

        DB::prohibitDestructiveCommands($isProduction);
        SeedCommand::prohibit($isProduction);
        KeyGenerateCommand::prohibit($isProduction);
        QueueClearCommand::prohibit($isProduction);
        FlushFailedCommand::prohibit($isProduction);
    }

    /**
     * Register Telescope and its migrations in the local environment only.
     */
    private function registerTelescope(): void
    {
        if ($this->app->environment('local') && class_exists(TelescopeServiceProvider::class)) {
            $this->app->register(TelescopeServiceProvider::class);
            $this->loadMigrationsFrom(base_path('vendor/laravel/telescope/database/migrations'));
        }
    }
}
