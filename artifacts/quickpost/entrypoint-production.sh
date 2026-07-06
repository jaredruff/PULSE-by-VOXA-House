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

cd ..
(sh scheduler.sh &)
exec php -S 0.0.0.0:"${PORT}" -t . router.php
