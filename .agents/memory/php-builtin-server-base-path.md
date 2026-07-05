---
name: PHP built-in server + reverse proxy base path
description: How to write a router.php for `php -S` when the app is served behind a shared reverse proxy under a URL prefix (e.g. /quickpost) that isn't stripped before reaching the service.
---

When a legacy PHP app (e.g. Laravel front-controller `index.php`) runs behind Replit's shared reverse proxy, requests arrive with the full path including the artifact's `previewPath` prefix (e.g. `/quickpost/assets/app.css`) — the proxy does not rewrite/strip it.

A `router.php` used with `php -S 0.0.0.0:$PORT -t <docroot> router.php` must:
1. Read `BASE_PATH` from env and strip it from `parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)` to get the app-relative URI.
2. For static assets matching an existing file, **do not** `return false` to let the built-in server serve it. The built-in server re-resolves the *original, unstripped* `REQUEST_URI` against the docroot when you return false — it has no knowledge of your rewritten `$uri`. Since there's no nested `quickpost/` folder inside the docroot, this 404s.
3. Instead, manually `readfile()` the static file with a correct `Content-Type` header (build a small extension→mime map), and `return true`.
4. For everything else, set `$_SERVER['SCRIPT_NAME']`/`PHP_SELF` to `$basePath . '/index.php'` before requiring the front controller, so frameworks that infer their base URL from SCRIPT_NAME vs REQUEST_URI (e.g. Symfony/Laravel) compute the right base path automatically.

**Why:** Silent 404s on every CSS/JS/image but working page HTML is the signature of this bug — easy to misdiagnose as a proxy or permissions issue when it's actually the `return false` semantics of PHP's built-in server.

**How to apply:** Any time you stand up a legacy PHP/Apache-oriented app as a Replit artifact using `php -S` instead of a real webserver, and it's served under a non-root `previewPath`.
