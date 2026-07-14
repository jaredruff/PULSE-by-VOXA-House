#!/usr/bin/env bash
# capture-dashboard-screenshot.sh
#
# Regenerates the two homepage dashboard screenshots from pulse-preview.php.
# Outputs:
#   assets/images/frontend/dashboard-screenshot.jpg      (1440×900, 1x)
#   assets/images/frontend/dashboard-screenshot@2x.jpg  (2880×1800, 2x)
#
# ── Environment notes ────────────────────────────────────────────────────────
#
#  Replit dev sandbox:
#    The Playwright Chromium binary that npx downloads links against glibc
#    system libs (libglib-2.0.so.0, etc.) that are not on the NixOS library
#    path, so it fails to launch. In Replit, regenerate the screenshots via
#    the Replit agent instead:
#
#      "Refresh the dashboard screenshot by visiting /pulse-preview.php"
#
#    The agent uses a real browser internally and can save the result with the
#    `save_to` parameter of the screenshot tool, then use ImageMagick to
#    produce the 2x version (see docs/regenerate-dashboard-screenshot.md).
#
#  Standard Linux / CI (Ubuntu, Debian, macOS):
#    This script works without modification. npx pulls Playwright + Chromium
#    on first run (~150 MB download). Subsequent runs use the cached binary.
#
# ── Requirements ─────────────────────────────────────────────────────────────
#   - Node.js + npx (standard Linux / CI environments)
#   - ImageMagick (magick or convert) — for PNG → JPEG conversion
#   - The QuickPost PHP server must be running on $PORT before you run this
#
# Usage:
#   ./capture-dashboard-screenshot.sh
#   PORT=4000 ./capture-dashboard-screenshot.sh

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"

# ── Configuration ────────────────────────────────────────────────────────────
PORT="${PORT:-3000}"
BASE_PATH="${BASE_PATH:-}"
SERVER_URL="http://127.0.0.1:${PORT}${BASE_PATH}/pulse-preview.php"

OUT_1X="${SCRIPT_DIR}/assets/images/frontend/dashboard-screenshot.jpg"
OUT_2X="${SCRIPT_DIR}/assets/images/frontend/dashboard-screenshot@2x.jpg"
TMP_1X="${SCRIPT_DIR}/assets/images/frontend/_tmp_1x.png"
TMP_2X="${SCRIPT_DIR}/assets/images/frontend/_tmp_2x.png"

# ── Wait for the server ──────────────────────────────────────────────────────
echo "→ Waiting for PHP server on port ${PORT}..."
i=0
while [ $i -lt 30 ]; do
  if curl -sf -o /dev/null "${SERVER_URL}"; then
    break
  fi
  sleep 1
  i=$((i + 1))
done
if ! curl -sf -o /dev/null "${SERVER_URL}"; then
  echo "✗ Server not responding at ${SERVER_URL} after 30 s."
  echo "  Start the QuickPost server first, then re-run this script."
  exit 1
fi
echo "  Server ready."

# ── Ensure Playwright + Chromium are installed ───────────────────────────────
echo "→ Installing Playwright / Chromium (skipped if already cached)..."
npx --yes playwright@latest install chromium 2>/dev/null || true

# Locate playwright in the npx cache so Node can require() it.
PW_MODULE_DIR=""
for candidate in $(find "${HOME}/.npm/_npx" -maxdepth 3 -name "playwright" -type d 2>/dev/null | sort -r); do
  if [ -f "${candidate}/index.js" ]; then
    PW_MODULE_DIR="$(dirname "${candidate}")"
    break
  fi
done

if [ -z "${PW_MODULE_DIR}" ]; then
  echo "✗ Could not locate playwright module in npx cache."
  echo "  Run: npx playwright@latest install chromium"
  echo "  Then re-run this script."
  exit 1
fi

# ── Capture both sizes with Playwright ───────────────────────────────────────
echo "→ Capturing screenshots via Playwright..."

NODE_PATH="${PW_MODULE_DIR}" node - <<EOF
const { chromium } = require('playwright');

(async () => {
  const browser = await chromium.launch();

  // 1x: 1440×900, standard pixel density
  const ctx1x = await browser.newContext({ deviceScaleFactor: 1 });
  const page1x = await ctx1x.newPage();
  await page1x.setViewportSize({ width: 1440, height: 900 });
  await page1x.goto('${SERVER_URL}', { waitUntil: 'networkidle', timeout: 30000 });
  await page1x.waitForTimeout(1500);
  await page1x.screenshot({
    path: '${TMP_1X}',
    clip: { x: 0, y: 0, width: 1440, height: 900 },
  });
  console.log('  1x PNG written');

  // 2x: deviceScaleFactor:2 → 2880×1800 pixels on disk
  const ctx2x = await browser.newContext({ deviceScaleFactor: 2 });
  const page2x = await ctx2x.newPage();
  await page2x.setViewportSize({ width: 1440, height: 900 });
  await page2x.goto('${SERVER_URL}', { waitUntil: 'networkidle', timeout: 30000 });
  await page2x.waitForTimeout(1500);
  await page2x.screenshot({
    path: '${TMP_2X}',
    clip: { x: 0, y: 0, width: 1440, height: 900 },
  });
  console.log('  2x PNG written');

  await browser.close();
})().catch(e => { console.error('Playwright error:', e.message); process.exit(1); });
EOF

# ── PNG → JPEG ────────────────────────────────────────────────────────────────
# Prefer 'magick' (IMv7) over the deprecated 'convert' alias.
magick_cmd() {
  if command -v magick &>/dev/null; then
    magick "$@"
  elif command -v convert &>/dev/null; then
    convert "$@"
  else
    echo "✗ ImageMagick not found. Install it and re-run."
    exit 1
  fi
}

convert_png_to_jpg() {
  local src="$1" dst="$2" quality="${3:-88}"
  magick_cmd "$src" -quality "$quality" "$dst"
  rm -f "$src"
}

echo "→ Converting PNGs to JPEG..."

if [ -f "${TMP_1X}" ]; then
  convert_png_to_jpg "${TMP_1X}" "${OUT_1X}" 88
  echo "  ✓ ${OUT_1X}"
else
  echo "  ✗ 1x PNG missing — Playwright capture failed (check the output above)."
  exit 1
fi

if [ -f "${TMP_2X}" ]; then
  convert_png_to_jpg "${TMP_2X}" "${OUT_2X}" 88
  echo "  ✓ ${OUT_2X}"
else
  echo "  ⚠ 2x PNG missing — upscaling 1x as fallback."
  magick_cmd "${OUT_1X}" -resize 200% -quality 88 "${OUT_2X}"
  echo "  ✓ ${OUT_2X} (upscaled fallback)"
fi

echo ""
echo "✓ Done. Commit the two updated JPEG files:"
echo "  git add assets/images/frontend/dashboard-screenshot.jpg"
echo "  git add assets/images/frontend/dashboard-screenshot@2x.jpg"
echo "  git commit -m 'chore: refresh dashboard screenshot'"
