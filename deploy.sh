#!/bin/sh

export NVM_DIR="$HOME/.nvm"
# shellcheck source=/dev/null
[ -s "$NVM_DIR/nvm.sh" ] && . "$NVM_DIR/nvm.sh"

export BUN_INSTALL="$HOME/.bun"
export PATH="$BUN_INSTALL/bin:${PNPM_HOME:-$HOME/.local/share/pnpm}:$HOME/.yarn/bin:$PATH"

set -e

sync_code() {
    [ -n "${GITHUB_REF_TYPE:-}" ] || return 0

    git fetch --prune --prune-tags --force

    case "$GITHUB_REF_TYPE" in
    tag) git checkout --force "refs/tags/${GITHUB_REF_NAME}" ;;
    branch) git checkout --force -B "${GITHUB_REF_NAME}" "refs/remotes/origin/${GITHUB_REF_NAME}" ;;
    esac
}

install_php_dependencies() {
    APP_ENV=$(grep '^APP_ENV=' .env | cut -d '=' -f2- | tr -d "\"'\r")

    if [ "$APP_ENV" = "local" ]; then
        composer install --no-interaction --prefer-dist
    else
        composer install --optimize-autoloader --no-dev --no-interaction --prefer-dist
    fi
}

build_frontend() {
    if [ -f package.json ]; then
        if [ -f bun.lock ] || [ -f bun.lockb ]; then
            bun install --frozen-lockfile
            bun run build
        elif [ -f pnpm-lock.yaml ]; then
            pnpm install --frozen-lockfile
            pnpm run build
        elif [ -f yarn.lock ]; then
            if [ "$(yarn --version | cut -d. -f1)" -ge 2 ]; then
                yarn install --immutable
            else
                yarn install --frozen-lockfile
            fi
            yarn run build
        elif [ -f package-lock.json ]; then
            npm ci --no-audit --no-fund
            npm run build
        else
            echo "No JavaScript lockfile found. Skipping frontend build."
        fi
    fi
}

deploy() {
    php artisan down --retry=30

    sync_code
    install_php_dependencies

    php artisan optimize:clear --except=cache
    build_frontend

    php artisan optimize
    php artisan migrate --force
    php artisan reload
    php artisan up
}

deploy
