#!/bin/sh
# Periodically triggers QuickPost's cron routes so scheduled posts, token
# refreshes, and subscription expirations actually get processed.
# The vendor app expects an external cron job to hit these routes; there is
# no OS-level cron available in this environment, so we emulate it here.
#
# On startup we fire both routes immediately so any posts that fell due while
# the server was restarting are picked up right away (no 60-second blind spot).

BASE_URL="http://127.0.0.1:${PORT}${BASE_PATH}"

# Wait for PHP to accept connections before the first hit (max ~30 s).
i=0
while [ $i -lt 30 ]; do
  if curl -s -o /dev/null -f "${BASE_URL}/"; then
    break
  fi
  sleep 1
  i=$((i + 1))
done

# Immediate startup pass — catches any posts due during the restart window.
curl -s -o /dev/null "${BASE_URL}/cron" || true
curl -s -o /dev/null "${BASE_URL}/cron/schedule-post" || true

while true; do
  sleep 60
  curl -s -o /dev/null "${BASE_URL}/cron" || true
  curl -s -o /dev/null "${BASE_URL}/cron/schedule-post" || true
done
