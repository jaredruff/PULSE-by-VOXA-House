# Regenerating the Homepage Dashboard Screenshot

The homepage "One Dashboard. Every Platform." section uses two static JPEGs:

| File | Size | Used for |
|------|------|----------|
| `assets/images/frontend/dashboard-screenshot.jpg` | 1440×900 | 1x displays |
| `assets/images/frontend/dashboard-screenshot@2x.jpg` | 2880×1800 | Retina / HiDPI displays |

These are **static images** — they don't update automatically when the admin UI changes.
Run the steps below whenever you restyle the admin panel, change the logo/colours, or
add new dashboard widgets, then commit the new images in the same PR.

---

## How it works

`pulse-preview.php` (in the QuickPost artifact root, next to `router.php`) is a
standalone, auth-free PHP page that renders a pixel-perfect static mock of the admin
dashboard. It loads the real admin CSS (`admin.css` + `custom-style.css`) so it
automatically picks up any CSS changes you commit — no manual tweaking needed after a
pure-CSS restyle.

`capture-dashboard-screenshot.sh` visits that page with a headless Chromium browser
(via Playwright, pulled on-demand with `npx`) and writes fresh JPEGs.

---

## Steps to regenerate

### Option A — Inside the Replit dev environment (recommended)

Playwright's downloaded Chromium binary links against glibc system libraries that aren't
on the NixOS library path, so `capture-dashboard-screenshot.sh` cannot launch the
browser inside Replit. Use the Replit agent instead:

1. **Make sure the QuickPost workflow is running** (check the workflow panel).
2. **Ask the Replit agent:**

   > "Refresh the homepage dashboard screenshot by screenshotting /pulse-preview.php
   > at 1440×900 and saving it to
   > `artifacts/quickpost/assets/images/frontend/dashboard-screenshot.jpg`,
   > then use ImageMagick to produce the 2x version at
   > `artifacts/quickpost/assets/images/frontend/dashboard-screenshot@2x.jpg`."

   The agent uses a real browser internally and runs the ImageMagick step automatically.

3. **Verify** the two output JPEGs look correct (correct colours, sidebar, stat cards).
4. **Commit:**

   ```bash
   git add artifacts/quickpost/assets/images/frontend/dashboard-screenshot.jpg
   git add artifacts/quickpost/assets/images/frontend/dashboard-screenshot@2x.jpg
   git commit -m "chore: refresh dashboard screenshot"
   ```

### Option B — Standard Linux / CI (Ubuntu, Debian, macOS)

This is the automated path for a real CI pipeline or a local machine where system libs
are present.

#### 1. Start the QuickPost server

```bash
cd artifacts/quickpost
PORT=8000 BASE_PATH="" php -S 0.0.0.0:8000 -t . router.php &
```

Or start the Replit QuickPost workflow and use its port.

#### 2. Run the capture script

```bash
cd artifacts/quickpost
PORT=8000 ./capture-dashboard-screenshot.sh
```

The script will:

1. Wait up to 30 s for the PHP server to be ready.
2. Pull Playwright + Chromium via `npx` (first run: ~150 MB download, cached after).
3. Open `pulse-preview.php` in headless Chromium at 1440×900 (1x) and 1440×900 @
   deviceScaleFactor:2 (producing a 2880×1800 PNG for the 2x file).
4. Convert both PNGs to JPEG at quality 88 using ImageMagick (`magick` or `convert`).

> **Custom port:**
> ```bash
> PORT=4000 ./capture-dashboard-screenshot.sh
> ```

#### 3. Verify and commit

```bash
identify assets/images/frontend/dashboard-screenshot.jpg
# → JPEG 1440x900

identify assets/images/frontend/dashboard-screenshot@2x.jpg
# → JPEG 2880x1800

git add assets/images/frontend/dashboard-screenshot.jpg
git add assets/images/frontend/dashboard-screenshot@2x.jpg
git commit -m "chore: refresh dashboard screenshot"
```

---

## Updating the preview page

If the real admin dashboard gains new widgets, a different layout, or a colour-scheme
change, edit `pulse-preview.php` before re-running the capture.

Key sections to update:

| What changed | Where in pulse-preview.php |
|---|---|
| Design tokens / colours | The `<style>` block — mirror changes from `custom-style.css` |
| Stat cards | The "Row 1: stat cards" comment block |
| Charts | The "Row 2: charts" comment block |
| Recent-posts table | The "Row 3: recent posts table" comment block |
| Sidebar nav items | The `<aside class="preview-sidebar">` block |
| Logo | The `<img src=".../logo_white.png">` — picks up file changes automatically |

---

## Troubleshooting

### "Server not responding" in Option B

Make sure the PHP server started successfully and is listening on the expected port.

### Playwright download is slow (Option B)

On first run `npx playwright@latest install chromium` downloads ~150 MB. Re-run the
script if it times out — the download resumes from where it left off.

### "libglib-2.0.so.0: cannot open shared object file" (Option B / NixOS)

You are on a NixOS-based system without the expected glibc libraries on `LD_LIBRARY_PATH`.
Use **Option A** (Replit agent) instead. On a standard Ubuntu/Debian CI runner this error
does not occur.

### ImageMagick not found (Option B)

Install it:
```bash
# Ubuntu / Debian
sudo apt-get install imagemagick

# macOS
brew install imagemagick
```

### 2x file is an upscaled copy, not a native render

This happens when the Playwright 2x capture fails. The fallback produces a mathematically
doubled 1x image, which is acceptable for most use cases. For a true native 2x render,
run Option B on a system where Playwright's Chromium launches successfully.
