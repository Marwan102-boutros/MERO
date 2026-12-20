#!/usr/bin/env bash
# Run only from an extracted preview, never over a working installation.
set -euo pipefail
cd "$(dirname "$0")"
if [[ -f .env && ! -f .mero-preview ]]; then
    echo "Existing environment detected. Extract this preview into a new directory."
    exit 1
fi
command -v php8.1 >/dev/null || { echo "PHP 8.1 CLI required"; exit 1; }
composer_path=$(command -v composer) || { echo "Composer required"; exit 1; }
php8.1 -r 'foreach (["pdo_sqlite","gd","mbstring","xml","curl","zip"] as $e) if (!extension_loaded($e)) {echo "Missing PHP 8.1 extension: $e\n";exit(1);}'
if [[ ! -f .env ]]; then
    [[ ! -f database/database.sqlite ]] || { echo "Existing database detected"; exit 1; }
    cp .env.example .env
    touch .mero-preview
fi
export DB_CONNECTION=sqlite DB_DATABASE="$PWD/database/database.sqlite" APP_ENV=local
unset DATABASE_URL
[[ ! -f bootstrap/cache/config.php ]] || { echo "Cached configuration detected"; exit 1; }
touch "$DB_DATABASE"
if [[ ! -f vendor/autoload.php ]]; then
    php8.1 "$composer_path" install --prefer-dist --no-interaction
fi
if grep -q '^APP_KEY=$' .env; then php8.1 artisan key:generate; fi
php8.1 artisan migrate --seed
php8.1 artisan demo:users
echo "Open http://127.0.0.1:8018"
exec php8.1 -S 127.0.0.1:8018 -t public server.php
