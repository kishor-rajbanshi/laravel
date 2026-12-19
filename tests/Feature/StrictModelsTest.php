<?php

declare(strict_types=1);

use App\Providers\AppServiceProvider;
use Illuminate\Database\Eloquent\Model;

afterEach(function () {
    app()->detectEnvironment(fn () => 'testing');

    (new AppServiceProvider(app()))->boot();
});

test('models are strict everywhere except production', function (string $environment, bool $strict) {
    app()->detectEnvironment(fn () => $environment);

    (new AppServiceProvider(app()))->boot();

    expect(Model::preventsLazyLoading())->toBe($strict)
        ->and(Model::preventsSilentlyDiscardingAttributes())->toBe($strict)
        ->and(Model::preventsAccessingMissingAttributes())->toBe($strict);
})->with([
    ['local', true],
    ['staging', true],
    ['testing', true],
    ['production', false],
]);
