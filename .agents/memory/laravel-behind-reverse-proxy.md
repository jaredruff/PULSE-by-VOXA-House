---
name: Laravel apps behind Replit's shared reverse proxy generate http:// URLs
description: Laravel 11+ needs an explicit trustProxies() call or it builds mixed-content (http://) links even though the public page is https, since the proxy terminates TLS and forwards plain HTTP internally.
---

Symptom: forms/redirects/asset links render as `http://<public-domain>/...` even though the app is only ever reached over `https://` through Replit's shared proxy. Browsers block form submissions to `http://` from an `https://` page as mixed content, breaking login and any POST form.

Root cause: the proxy terminates TLS and forwards the request internally as plain HTTP, but sets `X-Forwarded-Proto: https` (and `X-Forwarded-Host`). Laravel only honors those headers if it explicitly trusts the proxy. Setting `APP_URL` in `.env` to the https domain is **not** enough — `url()`/form helpers use the current request's detected scheme, not `APP_URL`, unless nothing else overrides it.

In Laravel 11+ (bootstrap/app.php style, no `Http/Kernel.php`), having an `App\Http\Middleware\TrustProxies` class present is **not sufficient** — it must also be registered via `$middleware->trustProxies(at: '*')` inside the `->withMiddleware()` closure in `bootstrap/app.php`, or it's never invoked and `request()->getTrustedProxies()` stays empty.

**How to apply:** Any Laravel app (especially Laravel 11+/12 vendor apps ported into this environment) running behind Replit's proxy that has broken forms, wrong redirect URLs, or mixed-content warnings — check `bootstrap/app.php` for `trustProxies()`, not just the middleware class file.
