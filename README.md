# Laravel Starter Kit

[![Tests](https://github.com/kishor-rajbanshi/laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/kishor-rajbanshi/laravel/actions/workflows/tests.yml)

A frontend-agnostic [Laravel 13](https://laravel.com) starter kit. It stays close to the official Laravel skeleton and adds strict code quality tools, AI tooling, Git hooks, and GitHub workflows for testing and deployment. It doesn't include authentication or a frontend framework, so you can add React, Vue, Svelte or Livewire, or build an API.

- [What's included](#whats-included)
- [Requirements](#requirements)
- [Getting started](#getting-started)
- [Commands](#commands)
- [Pre-commit hook](#pre-commit-hook)
- [GitHub workflows](#github-workflows)
- [Deployment](#deployment)
- [Working on the kit](#working-on-the-kit)

## What's included

| Area          | Tools                                                                                                                                                                                                                                       |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Testing       | [Pest](https://pestphp.com) in parallel, with 100% type coverage and 100% code coverage required                                                                                                                                            |
| Code quality  | [Pint](https://laravel.com/docs/pint) for PHP and Blade, [Larastan](https://github.com/larastan/larastan) at the `max` level, [Rector](https://getrector.com) with Laravel rules, [PHP Insights](https://github.com/nunomaduro/phpinsights) |
| Frontend      | [Vite+](https://viteplus.dev) for building, linting and formatting, [Tailwind CSS 4](https://tailwindcss.com), TypeScript                                                                                                                   |
| Debugging     | [Telescope](https://laravel.com/docs/telescope), [Debugbar](https://github.com/fruitcake/laravel-debugbar), [Pail](https://laravel.com/docs/logging#tailing-log-messages-using-pail)                                                        |
| AI and editor | [Laravel Boost](https://laravel.com/docs/boost), [Laravel Brain](https://github.com/laramint/laravel-brain), [Pao](https://github.com/laravel/pao), [IDE Helper](https://github.com/barryvdh/laravel-ide-helper)                            |
| Automation    | Pre-commit hook, Dependabot, and GitHub workflows for tests, linting and deployment                                                                                                                                                         |

Every PHP file uses `declare(strict_types=1)`, and Pint adds it to new ones. Composer also waits 3 days before installing newly released packages, except Laravel's own and selected security fixes.

## Requirements

- PHP 8.3 or newer
- Composer
- Node.js 22.18+, 24.11+ or 26+
- PCOV or Xdebug, only if you want code coverage locally

## Getting started

With the [Laravel installer](https://laravel.com/docs/installation):

```sh
laravel new my-app --using=kishor-rajbanshi/laravel
```

With Composer:

```sh
composer create-project kishor-rajbanshi/laravel my-app
cd my-app
npm install && npm run build
```

Or from a clone:

```sh
git clone https://github.com/kishor-rajbanshi/laravel.git my-app
cd my-app
composer setup
```

Then start the app and open <http://localhost:8000>:

```sh
composer dev
```

New projects use SQLite. To use another database, change the `DB_*` values in `.env` and run `php artisan migrate`.

Telescope is available at <http://localhost:8000/telescope>, only when `APP_ENV` is `local`. Run `php artisan telescope:clear` to delete its recorded data, or set `TELESCOPE_ENABLED=false` in `.env` to turn it off.

> [!NOTE]
> `composer setup` generates a new `APP_KEY` each time it runs, so use it only for the first setup.

## Commands

### Everyday

| Command               | What it does                                                       |
| --------------------- | ------------------------------------------------------------------ |
| `composer dev`        | Starts the server, queue worker, log viewer and Vite               |
| `composer lint`       | Formats PHP and Blade files                                        |
| `composer refactor`   | Applies Rector's improvements. Run `composer lint` afterwards      |
| `npm run check:fix`   | Formats and lints the frontend files                               |
| `npm run build`       | Builds the frontend. Use `npm run build:ssr` to also build for SSR |
| `composer ide-helper` | Regenerates the IDE Helper files                                   |

### Checks

| Command                        | What it checks                                                |
| ------------------------------ | ------------------------------------------------------------- |
| `composer ci:check`            | Everything: the frontend check, then `composer test`          |
| `composer test`                | Every PHP check below, plus the tests                         |
| `composer refactor:test`       | Whether Rector would change anything                          |
| `composer lint:test`           | PHP and Blade formatting                                      |
| `composer types:check`         | Types, with PHPStan                                           |
| `composer type-coverage:check` | 100% type coverage                                            |
| `composer coverage:check`      | 100% code coverage. Skipped when PCOV or Xdebug isn't enabled |
| `npm run check`                | Frontend formatting, linting and types                        |
| `php artisan insights`         | Code quality scores. Not part of `composer test`              |

Options after `--` go to Pest only:

```sh
composer test -- --filter=UserTest
composer test -- --processes=4
```

To run the tests without parallel, use `vendor/bin/pest`.

### Occasional

| Command                     | What it does                                                                                                    |
| --------------------------- | --------------------------------------------------------------------------------------------------------------- |
| `composer phpstan:baseline` | Saves the current PHPStan errors to `phpstan-baseline.neon`. Add that file to `includes` in `phpstan.neon.dist` |
| `composer git-hooks`        | Turns on the pre-commit hook                                                                                    |
| `php artisan brain:scan`    | Opens an interactive map of your application                                                                    |
| `php artisan boost:install` | Chooses which AI agents Boost sets up. The generated files are ignored by Git, so each developer has their own  |

## Pre-commit hook

The installation turns on a hook in `.githooks/pre-commit`. Before each commit it:

1. Fixes the staged frontend files with Vite+.
2. Formats the staged PHP and Blade files with Pint.
3. Runs PHPStan, if a PHP or Blade file is staged.

Pint only checks, and never rewrites, when a PHP file is partly staged. Without `node_modules`, the frontend and Blade steps are skipped.

The hook stays fast by leaving out Rector, the tests and the coverage checks. Run `composer ci:check` before you push to catch those too.

## GitHub workflows

| Workflow                    | Runs on                                      | What it does                                                                    |
| --------------------------- | -------------------------------------------- | ------------------------------------------------------------------------------- |
| `tests.yml`                 | Pull requests, pushes to `main`, and nightly | Runs `composer ci:check` on PHP 8.3, 8.4, 8.5 and 8.6                           |
| `lint.yml`                  | Every branch push                            | Fixes the code style and commits the result                                     |
| `dependabot-auto-merge.yml` | Dependabot pull requests                     | Turns on auto-merge                                                             |
| `deploy.yml`                | Pushes to `main`, version tags, and manually | Deploys to staging or production. Off by default, see [Deployment](#deployment) |

Dependabot checks GitHub Actions, Composer and npm packages every week, and skips major versions of the Composer and npm ones.

### Recommended repository settings

1. **Require the tests.** Under **Settings → Rules → Rulesets**, require the `PHP 8.3`, `PHP 8.4`, `PHP 8.5` and `PHP 8.6` checks on `main`. Without this, Dependabot's pull requests can merge before the tests finish.
2. **Allow auto-merge** and merge commits under **Settings → General**.
3. **Add a token (optional).** GitHub doesn't run the tests on commits that `lint.yml` pushes with the default token. To fix that, create a fine-grained personal access token with read and write access to **Contents**, and save it as an Actions secret named `CI_TOKEN`.

> [!IMPORTANT]
> If you create your app on PHP 8.4 or newer, its `composer.lock` may contain packages that don't support PHP 8.3. Set `php-version` in `lint.yml` and the `php` list in `tests.yml` to the versions your app supports. Otherwise those workflows fail, and so do deployments.

## Deployment

`deploy.yml` connects to your server over SSH and runs `deploy.sh`, after the tests pass.

| Trigger                            | Deploys           | To                 |
| ---------------------------------- | ----------------- | ------------------ |
| Push to `main`                     | `main`            | Staging            |
| Push a tag like `v1.2.3`           | That tag          | Production         |
| **Run workflow** button in Actions | Any branch or tag | Whichever you pick |

To turn it on:

1. On each server, install PHP, Composer and Node.js, clone your repository, and create its `.env` file with an `APP_KEY`.
2. Under **Settings → Environments**, create `staging` and `production`. Add these to each one:

    | Name              | Type     | Example           |
    | ----------------- | -------- | ----------------- |
    | `SSH_HOST`        | Variable | `203.0.113.10`    |
    | `SSH_PORT`        | Variable | `22`              |
    | `SSH_USERNAME`    | Variable | `deploy`          |
    | `DEPLOY_PATH`     | Variable | `/var/www/my-app` |
    | `SSH_PRIVATE_KEY` | Secret   | The private key   |

3. Under **Settings → Secrets and variables → Actions → Variables**, add the repository variable `DEPLOY_ENABLED` with the value `true`. Until then, every deployment is skipped.

`deploy.sh` puts the app in maintenance mode, updates the code, installs the dependencies, builds the frontend, caches the configuration, runs the migrations, and brings the app back up. It uses Bun, pnpm, Yarn or npm, depending on your lock file, and skips the frontend build if there isn't one.

If a deployment fails partway, the app stays in maintenance mode. Fix the problem and deploy again, or deploy an earlier tag. Deploying an earlier tag doesn't undo migrations.

## Working on the kit

This section is for developing the starter kit itself, not for apps built from it.

```sh
git clone https://github.com/kishor-rajbanshi/laravel.git
cd laravel
composer kit:setup
```

`kit:setup` runs `composer setup`, but keeps the kit's own files in place and hides `composer.lock` and `package-lock.json` from Git, because the kit doesn't commit them.

Don't run `composer setup` in the kit: it prepares a new app, so it removes the `kit:*` scripts and the kit's own files. Start the name of any kit-only script with `kit:`, and don't put it last in `scripts`, so that it gets removed from new apps.

Some files differ between the kit and the apps built from it:

| File                                  | In the kit                                  | In new apps                                          |
| ------------------------------------- | ------------------------------------------- | ---------------------------------------------------- |
| `.github/workflows/sync-skeleton.yml` | Merges Laravel's skeleton changes each week | Removed                                              |
| `.github/dependabot.yml`              | Updates GitHub Actions only                 | Replaced by `dependabot.yml.dist`, which covers more |
| `config/insights.php`                 | Not included                                | Published during installation                        |
| `composer.json`                       | Includes the `kit:*` scripts                | `kit:*` scripts removed                              |

`sync-skeleton.yml` opens a pull request from the `skeleton` branch, which merges by itself once the tests pass. If there are conflicts, resolve them and use a merge commit, not a squash. It needs the `CI_TOKEN` secret, with read and write access to **Contents**, **Pull requests** and **Workflows**.

## License

This starter kit is open-source software licensed under the [MIT license](https://github.com/kishor-rajbanshi/laravel/blob/main/LICENSE).
