#!/bin/sh
# Production entrypoint for QuickPost.
# .env is gitignored (and .env.production is a committed template with a
# placeholder for APP_URL), so we materialize .env here from the deployed
# domain on every start. This also survives custom-domain / redeploy churn.
set -e

cd "$(dirname "$0")/application"

DOMAIN=$(echo "$REPLIT_DOMAINS" | cut -d',' -f1)
if [ -n "$DOMAIN" ]; then
  APP_URL="https://${DOMAIN}${BASE_PATH}"
else
  APP_URL="http://localhost:${PORT}${BASE_PATH}"
fi

sed "s#__APP_URL__#${APP_URL}#" .env.production > .env

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/framework/testing storage/app/public storage/app/private/public storage/logs bootstrap/cache

php artisan config:clear >/dev/null 2>&1 || true

# Autoscale filesystems are ephemeral. Import the bundled SQLite dataset into
# persistent PostgreSQL exactly once, then apply only future Laravel migrations.
export DB_CONNECTION=pgsql
export SESSION_DRIVER=database
export SESSION_CONNECTION=pgsql
if [ -n "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ] && [ "${DB_URL}" != "${DATABASE_URL}" ]; then
    echo "QuickPost startup failed: DB_URL and DATABASE_URL point to different databases." >&2
    exit 1
fi
export DB_URL="${DB_URL:-${DATABASE_URL:?QuickPost startup failed: DATABASE_URL is not set.}}"
php ../scripts/import-sqlite-to-postgres.php database/database.sqlite --migrate

cd ..
(sh scheduler.sh &)
exec php -S 0.0.0.0:"${PORT}" -t . router.php
