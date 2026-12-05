#!/usr/bin/env bash
set -euo pipefail

# Hostinger deployment & asset sync helper for mancokuto.trpl25.com
# Expected directory structure:
#   /home/u169077025/domains/mancokuto.trpl25.com/mancokuto-app  (this git repo)
#   /home/u169077025/domains/mancokuto.trpl25.com/public_html    (Hostinger web root)

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
DOMAIN_DIR="$(dirname "$APP_DIR")"
PUBLIC_HTML="$DOMAIN_DIR/public_html"

echo "==> App directory: $APP_DIR"
echo "==> Public HTML:   $PUBLIC_HTML"

if [ ! -f "$APP_DIR/.env" ]; then
    echo "ERROR: $APP_DIR/.env not found. Copy deploy/hostinger/.env.hostinger.example to .env first."
    exit 1
fi

cd "$APP_DIR"

echo "==> Installing Composer dependencies (production)..."
composer install --no-dev --optimize-autoloader --no-interaction

if [ "${FORCE_NPM_BUILD:-0}" = "1" ] || [ ! -f "$APP_DIR/public/build/manifest.json" ]; then
    echo "==> Building Vite frontend assets with Hostinger alt-nodejs22 (single-threaded for CageFS)..."
    if [ -f /opt/alt/alt-nodejs22/enable ]; then
        # shellcheck disable=SC1091
        source /opt/alt/alt-nodejs22/enable
    fi
    export RAYON_NUM_THREADS=1
    export TOKIO_WORKER_THREADS=1
    export UV_THREADPOOL_SIZE=1
    export NODE_OPTIONS="--max-old-space-size=512"
    npm ci
    npm run build
else
    echo "==> Using pre-built Vite assets from public/build/ (set FORCE_NPM_BUILD=1 to rebuild on server)..."
fi

echo "==> Syncing public assets into $PUBLIC_HTML..."
mkdir -p "$PUBLIC_HTML"
rm -f "$PUBLIC_HTML/default.php"
rm -rf "$PUBLIC_HTML/build" "$PUBLIC_HTML/images"

cp -r "$APP_DIR/public/build" "$PUBLIC_HTML/build"
cp -r "$APP_DIR/public/images" "$PUBLIC_HTML/images"
cp "$APP_DIR/public/.htaccess" "$PUBLIC_HTML/.htaccess"
cp "$APP_DIR/public/robots.txt" "$PUBLIC_HTML/robots.txt"
cp "$APP_DIR/public/favicon.ico" "$PUBLIC_HTML/favicon.ico"
cp "$APP_DIR/public/favicon-32x32.png" "$PUBLIC_HTML/favicon-32x32.png"
cp "$APP_DIR/public/apple-touch-icon.png" "$PUBLIC_HTML/apple-touch-icon.png"
cp "$APP_DIR/deploy/hostinger/public_html/index.php" "$PUBLIC_HTML/index.php"

echo "==> Ensuring storage symlink and permissions..."
mkdir -p "$APP_DIR/storage/app/public" "$APP_DIR/storage/framework/cache" "$APP_DIR/storage/framework/sessions" "$APP_DIR/storage/framework/views" "$APP_DIR/bootstrap/cache"
ln -sfn "$APP_DIR/storage/app/public" "$PUBLIC_HTML/storage"
chmod -R 775 "$APP_DIR/storage" "$APP_DIR/bootstrap/cache"

echo "==> Running database migrations and Laravel caches..."
/usr/bin/php artisan migrate --force
/usr/bin/php artisan optimize:clear
/usr/bin/php artisan config:cache
/usr/bin/php artisan route:cache
/usr/bin/php artisan view:cache
/usr/bin/php artisan event:cache

echo "==> Done! Verify https://mancokuto.trpl25.com and https://mancokuto.trpl25.com/up"
