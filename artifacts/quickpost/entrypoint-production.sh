#!/bin/sh
# Production entrypoint for QuickPost.
# Production configuration comes from the process environment. Do not depend
# on ignored .env files because they are not included in deployment builds.
set -e

ARTIFACT_DIR=$(CDPATH= cd -- "$(dirname "$0")" && pwd)
cd "${ARTIFACT_DIR}/application"

DOMAIN=$(echo "$REPLIT_DOMAINS" | cut -d',' -f1)
if [ -n "$DOMAIN" ]; then
  export APP_URL="https://${DOMAIN}${BASE_PATH}"
else
  export APP_URL="http://localhost:${PORT}${BASE_PATH}"
fi

export APP_NAME="${APP_NAME:-QuickPost}"
export APP_ENV=production
export APP_DEBUG=false
export APP_TIMEZONE="${APP_TIMEZONE:-UTC}"
export LOG_CHANNEL="${LOG_CHANNEL:-stack}"
export LOG_LEVEL="${LOG_LEVEL:-error}"
export CACHE_STORE="${CACHE_STORE:-file}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"
export SESSION_DRIVER="${SESSION_DRIVER:-file}"
export DEBUGBAR_ENABLED=false

if [ -z "${APP_KEY:-}" ]; then
    : "${SESSION_SECRET:?QuickPost startup failed: SESSION_SECRET is not set.}"
    APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("SESSION_SECRET"), true));')"
    export APP_KEY
fi

# Remove any stale build-time file so process environment remains authoritative.
rm -f .env

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/framework/testing storage/app/public storage/app/private/public storage/logs bootstrap/cache

php artisan config:clear >/dev/null 2>&1 || true

# Autoscale filesystems are ephemeral. Import the bundled SQLite dataset into
# persistent PostgreSQL exactly once, then apply only future Laravel migrations.
export DB_CONNECTION=pgsql
if [ -n "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ] && [ "${DB_URL}" != "${DATABASE_URL}" ]; then
    echo "QuickPost startup failed: DB_URL and DATABASE_URL point to different databases." >&2
    exit 1
fi
export DB_URL="${DB_URL:-${DATABASE_URL:?QuickPost startup failed: DATABASE_URL is not set.}}"

SEED_FILE=$(mktemp "${TMPDIR:-/tmp}/quickpost-seed.XXXXXX.sqlite")
trap 'rm -f "${SEED_FILE}"' EXIT HUP INT TERM
gzip -dc "${ARTIFACT_DIR}/database-seed.sqlite.gz" > "${SEED_FILE}"
php ../scripts/import-sqlite-to-postgres.php "${SEED_FILE}" --migrate
rm -f "${SEED_FILE}"
trap - EXIT HUP INT TERM

cd ..
(sh scheduler.sh &)
exec php -S 0.0.0.0:"${PORT}" -t . router.php
