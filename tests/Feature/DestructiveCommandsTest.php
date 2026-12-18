<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;

afterEach(function () {
    app()->detectEnvironment(fn () => 'testing');

    (new AppServiceProvider(app()))->boot();
});

test('destructive commands are prohibited in production', function (string $command, array $parameters) {
    app()->detectEnvironment(fn () => 'production');

    (new AppServiceProvider(app()))->boot();

    $this->artisan($command, $parameters)
        ->expectsOutputToContain('This command is prohibited from running in this environment.')
        ->doesntExpectOutputToContain('base64:');
})->with([
    ['db:wipe', ['--force' => true]],
    ['migrate:fresh', ['--force' => true]],
    ['migrate:refresh', ['--force' => true]],
    ['migrate:reset', ['--force' => true]],
    ['migrate:rollback', ['--force' => true]],
    ['db:seed', ['--force' => true]],
    ['key:generate', ['--show' => true]],
    ['queue:clear', ['--force' => true]],
    ['queue:flush', []],
]);

test('destructive commands are allowed outside production', function (string $environment) {
    app()->detectEnvironment(fn () => $environment);

    (new AppServiceProvider(app()))->boot();

    $this->artisan('key:generate', ['--show' => true])->assertSuccessful();
})->with(['local', 'staging', 'testing']);
