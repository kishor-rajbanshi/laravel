<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use Laravel\Telescope\TelescopeServiceProvider;

test('telescope is registered only in the local environment', function (string $environment, bool $registered) {
    app()->detectEnvironment(fn () => $environment);

    (new AppServiceProvider(app()))->register();

    expect(app()->providerIsLoaded(TelescopeServiceProvider::class))->toBe($registered);
})->with([
    ['local', true],
    ['staging', false],
    ['production', false],
]);
