#!/bin/sh
# Periodically triggers QuickPost's cron routes so scheduled posts, token
# refreshes, and subscription expirations actually get processed.
# The vendor app expects an external cron job to hit these routes; there is
# no OS-level cron available in this environment, so we emulate it here.

BASE_URL="http://127.0.0.1:${PORT}${BASE_PATH}"

while true; do
  sleep 60
  curl -s -o /dev/null "${BASE_URL}/cron" || true
  curl -s -o /dev/null "${BASE_URL}/cron/schedule-post" || true
done
