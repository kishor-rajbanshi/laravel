<?php

declare(strict_types=1);

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Laravel\Boost\Install\ThirdPartyPackage;
use Laravel\Boost\Support\Config;
use Laravel\Roster\ProjectManager;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

if (class_exists(Config::class)) {
    Artisan::command('boost:sync-packages', function (Config $config, ProjectManager $project): void {
        $configuredPackages = $config->getPackages();

        $newPackages = ThirdPartyPackage::discover($project)
            ->keys()
            ->reject(fn (string $name): bool => in_array($name, $configuredPackages, true))
            ->values()
            ->all();

        if ($newPackages === []) {
            return;
        }

        $config->setPackages([...$configuredPackages, ...$newPackages]);

        $this->info('Added Boost packages: '.implode(', ', $newPackages));
    })->purpose('Opt every direct dependency that ships Boost guidelines or skills into boost.json');
}
