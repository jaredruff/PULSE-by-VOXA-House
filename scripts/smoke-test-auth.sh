#!/usr/bin/env bash
# Smoke test: registration → profile → dashboard, then login → dashboard
# Verifies the two critical auth flows work after any app restart.
# Cleans up the test user through Laravel using the same configured database.
#
# Routes under test:
#   POST /user/register           — creates a new account
#   POST /user/user/data/submit   — profile completion step (required after registration)
#   POST /user/login              — log in with existing credentials
#   GET  /user/dashboard          — user home page (HTTP 200 only when profile is complete)
#   GET  /user/logout             — session teardown
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:80}"
APP_DIR="${APP_DIR:-artifacts/quickpost/application}"
COOKIE_JAR=$(mktemp)
HEADER_DUMP=$(mktemp)
TIMESTAMP=$(date +%s)
TEST_EMAIL="smoketest.${TIMESTAMP}@example.com"
TEST_USERNAME="smoketest${TIMESTAMP}"
TEST_PASSWORD="Smoke#Test1!"
PASS=0
FAIL=0

log()  { echo "[smoke] $*"; }
ok()   { echo "[smoke] ✓ $*"; PASS=$((PASS+1)); }
fail() { echo "[smoke] ✗ $*" >&2; FAIL=$((FAIL+1)); }

cleanup() {
  rm -f "$COOKIE_JAR" "$HEADER_DUMP" 2>/dev/null || true
  (
    cd "$APP_DIR"
    TEST_EMAIL="$TEST_EMAIL" php -r '
      try {
          require "vendor/autoload.php";
          $app = require "bootstrap/app.php";
          $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
          $deleted = App\Models\User::where("email", getenv("TEST_EMAIL"))->delete();
          echo "[smoke] Cleaned up test user — {$deleted} row(s) deleted." . PHP_EOL;
      } catch (Throwable $exception) {
          echo "[smoke] Warning: could not clean up test user: {$exception->getMessage()}" . PHP_EOL;
      }
    '
  ) 2>/dev/null || log "Warning: Laravel cleanup failed"
}
trap cleanup EXIT

# ── Wait for server ──────────────────────────────────────────────────────────
log "Waiting for QuickPost server…"
for i in $(seq 1 30); do
  if curl -sf --max-time 3 "${BASE_URL}/" -o /dev/null; then
    log "Server is up (attempt ${i})"
    break
  fi
  if [ "$i" -eq 30 ]; then
    fail "Server did not respond after 30 attempts"
    exit 1
  fi
  sleep 1
done

# ── Helper: extract CSRF token from a page ───────────────────────────────────
get_csrf() {
  local url="$1"
  local cookiejar="$2"
  curl -s --max-time 10 -c "$cookiejar" -b "$cookiejar" "$url" \
    | grep -oP 'name="_token"\s+value="\K[^"]+' | head -1
}

# ── Helper: get the Location header from the last response header dump ───────
get_location() {
  grep -i "^Location:" "$HEADER_DUMP" | tail -1 | tr -d '\r\n' | sed 's/^[Ll]ocation: *//'
}

# ── Helper: POST form data, return HTTP status; Location goes to HEADER_DUMP ─
post_form() {
  local url="$1"; shift
  curl -s --max-time 15 \
    -c "$COOKIE_JAR" -b "$COOKIE_JAR" \
    -D "$HEADER_DUMP" \
    -o /dev/null \
    -w "%{http_code}" \
    "$@" \
    "$url"
}

# ────────────────────────────────────────────────────────────────────────────
# FLOW 1: Register → Profile → Dashboard
# ────────────────────────────────────────────────────────────────────────────
log "=== Flow 1: Register → Profile → Dashboard ==="

# 1a. Get CSRF from the register page
CSRF=$(get_csrf "${BASE_URL}/user/register" "$COOKIE_JAR")
if [ -z "$CSRF" ]; then
  fail "Could not retrieve CSRF token from /user/register"
  exit 1
fi
ok "Got CSRF token from /user/register"

# 1b. Submit registration (agree=1 satisfies the terms-acceptance requirement)
REG_STATUS=$(post_form "${BASE_URL}/user/register" \
  -d "_token=${CSRF}" \
  -d "email=${TEST_EMAIL}" \
  -d "username=${TEST_USERNAME}" \
  -d "password=${TEST_PASSWORD}" \
  -d "password_confirmation=${TEST_PASSWORD}" \
  -d "agree=1")

if [[ "$REG_STATUS" == "302" ]]; then
  ok "POST /user/register → 302"
else
  fail "POST /user/register returned HTTP ${REG_STATUS} (expected 302)"
  exit 1
fi

REG_LOC=$(get_location)
if echo "$REG_LOC" | grep -q "user/dashboard"; then
  ok "Registration redirects to /user/dashboard"
else
  fail "Expected redirect to /user/dashboard, got: '${REG_LOC}'"
  exit 1
fi

# 1c. Dashboard middleware redirects new users to the profile page — follow it
DASH1_STATUS=$(curl -s --max-time 10 \
  -c "$COOKIE_JAR" -b "$COOKIE_JAR" \
  -D "$HEADER_DUMP" \
  -o /dev/null \
  -w "%{http_code}" \
  "$REG_LOC")

if [[ "$DASH1_STATUS" == "302" ]]; then
  PROFILE_URL=$(get_location)
  ok "Dashboard correctly redirects new user to profile page (${PROFILE_URL})"
elif [[ "$DASH1_STATUS" == "200" ]]; then
  # Profile step was skipped (unexpected but not a blocker)
  PROFILE_URL=""
  ok "Dashboard loaded directly after registration (no profile step)"
else
  fail "GET /user/dashboard returned unexpected HTTP ${DASH1_STATUS}"
  exit 1
fi

# 1d. Complete the profile if we were redirected to it
if [ -n "$PROFILE_URL" ]; then
  CSRF2=$(get_csrf "$PROFILE_URL" "$COOKIE_JAR")
  if [ -z "$CSRF2" ]; then
    fail "Could not retrieve CSRF token from profile page (${PROFILE_URL})"
    exit 1
  fi
  ok "Got CSRF token from profile page"

  # Submit URL is the profile page path + /submit
  SUBMIT_URL="${PROFILE_URL}/submit"
  PROFILE_STATUS=$(post_form "$SUBMIT_URL" \
    -d "_token=${CSRF2}" \
    -d "firstname=Smoke" \
    -d "lastname=Test" \
    -d "mobile=5550001111" \
    -d "mobile_code=+1" \
    -d "country_code=US" \
    -d "country=United States" \
    -d "address=123 Test St")

  if [[ "$PROFILE_STATUS" == "302" ]]; then
    ok "POST ${SUBMIT_URL} → 302"
  else
    fail "POST ${SUBMIT_URL} returned HTTP ${PROFILE_STATUS} (expected 302)"
    exit 1
  fi

  PROFILE_LOC=$(get_location)
  if echo "$PROFILE_LOC" | grep -q "user/dashboard"; then
    ok "Profile submission redirects to /user/dashboard"
  else
    fail "Expected redirect to /user/dashboard after profile, got: '${PROFILE_LOC}'"
    exit 1
  fi
fi

# 1e. Confirm the dashboard now loads with HTTP 200
DASH2_STATUS=$(curl -sf --max-time 10 \
  -c "$COOKIE_JAR" -b "$COOKIE_JAR" \
  -o /dev/null -w "%{http_code}" \
  "${BASE_URL}/user/dashboard")
if [[ "$DASH2_STATUS" == "200" ]]; then
  ok "Dashboard page loads HTTP 200 after profile completion"
else
  fail "Dashboard returned HTTP ${DASH2_STATUS} (expected 200) after profile completion"
  exit 1
fi

# Logout before login test
curl -s --max-time 10 -c "$COOKIE_JAR" -b "$COOKIE_JAR" \
  -o /dev/null "${BASE_URL}/user/logout" || true
ok "Logged out — Flow 1 complete"

# ────────────────────────────────────────────────────────────────────────────
# FLOW 2: Login → Dashboard
# ────────────────────────────────────────────────────────────────────────────
log "=== Flow 2: Login → Dashboard ==="

# Fresh session
rm -f "$COOKIE_JAR"

CSRF3=$(get_csrf "${BASE_URL}/user/login" "$COOKIE_JAR")
if [ -z "$CSRF3" ]; then
  fail "Could not retrieve CSRF token from /user/login"
  exit 1
fi
ok "Got CSRF token from /user/login"

LOGIN_STATUS=$(post_form "${BASE_URL}/user/login" \
  -d "_token=${CSRF3}" \
  -d "username=${TEST_USERNAME}" \
  -d "password=${TEST_PASSWORD}")

if [[ "$LOGIN_STATUS" == "302" ]]; then
  ok "POST /user/login → 302"
else
  fail "POST /user/login returned HTTP ${LOGIN_STATUS} (expected 302)"
  exit 1
fi

LOGIN_LOC=$(get_location)
if echo "$LOGIN_LOC" | grep -q "user/dashboard"; then
  ok "Login redirects to /user/dashboard"
else
  fail "Expected redirect to /user/dashboard after login, got: '${LOGIN_LOC}'"
  exit 1
fi

DASH3_STATUS=$(curl -sf --max-time 10 \
  -c "$COOKIE_JAR" -b "$COOKIE_JAR" \
  -o /dev/null -w "%{http_code}" \
  "${BASE_URL}/user/dashboard")
if [[ "$DASH3_STATUS" == "200" ]]; then
  ok "Dashboard page loads HTTP 200 after login"
else
  fail "Dashboard returned HTTP ${DASH3_STATUS} (expected 200) after login"
  exit 1
fi

# Logout
curl -s --max-time 10 -c "$COOKIE_JAR" -b "$COOKIE_JAR" \
  -o /dev/null "${BASE_URL}/user/logout" || true
ok "Logged out — Flow 2 complete"

# ────────────────────────────────────────────────────────────────────────────
# Summary
# ────────────────────────────────────────────────────────────────────────────
echo ""
log "Results: ${PASS} passed, ${FAIL} failed"
if [ "$FAIL" -gt 0 ]; then
  exit 1
fi
log "All checks passed."
