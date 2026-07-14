# Artifacts Monorepo

A pnpm monorepo hosting multiple independent artifacts (apps/services) behind a shared reverse proxy.

## First-time setup (fresh clone)

Run this once after cloning to activate the secret-scanning pre-commit hook:

```bash
git config core.hooksPath .githooks
```

The hook (`.githooks/pre-commit`) blocks commits that contain common secret patterns (OpenAI keys, Stripe keys, Google OAuth secrets, AWS credentials, GitHub tokens, etc.). It checks only the staged diff, skips binary/generated files, and can be bypassed with `git commit --no-verify` when you are certain a match is a false positive.

## Run & Operate

- `pnpm --filter @workspace/api-server run dev` — run the API server (port 5000)
- `pnpm run typecheck` — full typecheck across all packages
- `pnpm run build` — typecheck + build all packages
- `pnpm --filter @workspace/api-spec run codegen` — regenerate API hooks and Zod schemas from the OpenAPI spec
- `pnpm --filter @workspace/db run push` — push DB schema changes (dev only)
- Required env: `DATABASE_URL` — Postgres connection string

## Stack

- pnpm workspaces, Node.js 24, TypeScript 5.9
- API: Express 5
- DB: PostgreSQL + Drizzle ORM
- Validation: Zod (`zod/v4`), `drizzle-zod`
- API codegen: Orval (from OpenAPI spec)
- Build: esbuild (CJS bundle)

## Where things live

- `artifacts/api-server/` — main Node/Express/Postgres API
- `artifacts/mockup-sandbox/` — canvas component preview server
- `artifacts/quickpost/` — standalone vendor PHP/Laravel 12 app ("QuickPost - Multiplatform Social Media Scheduler"), served via `php -S` with a custom `router.php`. Own SQLite DB at `artifacts/quickpost/application/database/database.sqlite`, isolated from the main Postgres DB. Preview path `/` (moved from `/quickpost` per user request — it's the only web artifact and now owns the root); admin panel at `/admin` (default creds `admin`/`admin` — change before any real use).

## Architecture decisions

- QuickPost runs on SQLite instead of MySQL/MariaDB: a real MySQL server wasn't reliably startable in this sandbox, and the app's own migrations are incomplete (the real schema lives in a vendor-provided MySQL dump). Schema + seed data were converted from that dump; a few MySQL-only SQL functions (`MONTHNAME`, `MONTH`, `YEAR`, `DAYNAME`) are shimmed via SQLite PDO user-defined functions in `AppServiceProvider::boot()`.
- QuickPost's admin panel theme is hardcoded in the vendor's 9500-line `assets/admin/css/admin.css` (not driven by the `general_settings.base_color`/`secondary_color` DB fields — those only affect the public-facing preset pages). The Voxa House dark rebrand was applied as an override layer instead of editing the vendor file: `assets/admin/css/custom-style.css` (loaded last, previously empty — intended vendor override point) holds the dark-theme rules, and `assets/admin/css/auth.css` (login-page-only stylesheet, loaded via `@push('style')` after custom-style.css) was edited directly for the login screen. Logo/favicon are `assets/images/general/{logo,logo_white,favicon}.png`, sized to the vendor's expected 458x96 / 128x128 — `logo.png`/`logo_white.png` now hold the official Voxa House wordmark (white text + bordered rect + "CREATOR NETWORK" tag, transparent bg) supplied by the user; `favicon.png` is still the generated "V" monogram (PHP GD + DejaVu Serif).
- QuickPost's admin sidebar (`admin/components/sidenav.blade.php`) menu labels/icons are `<span class="menu-title">`/`<i class="menu-icon">` children inside the nav `<a>`. The vendor's `admin.css` sets `color` directly on `.menu-title`/`.menu-icon` (dark gray `#373737`), which beats a `!important` color set only on the parent `<a>`/`.nav-link` (an element's own non-inherited color declaration always wins over an inherited one, `!important` or not). Any future sidebar text-color override must target `.sidebar__menu .menu-title` / `.menu-icon` directly (see `custom-style.css`), not just the parent link.

- QuickPost's public frontend header (`presets/default/components/header.blade.php`) uses a minimal split-nav editorial layout: menu items are divided in half in PHP (`$pagesLeft`/`$pagesRight`) and rendered left-of-logo / right-of-logo, with the centered logo in the middle and social icons + account icon on the far right (`header__main--split`/`header__logo--center`/`header__widgets--split` in `custom.css`). Below 991px both nav halves hide and only the logo + social/account icons show (existing offcanvas menu still covers full nav on mobile). Social icons are pre-cropped static PNGs at `assets/images/frontend/social/{instagram,x,tiktok,linkedin,facebook,youtube}.png`, extracted/cropped+made-transparent (via ImageMagick) from a user-supplied gold icon sheet (EPS/JPG source, not committed) — not vector, so adding a new platform icon means re-cropping from that source or sourcing a new one, not editing an existing PNG.
- The public homepage hero (`home.blade.php`) is a full-bleed editorial hero (Fendi-style): a background photo with a dark gradient scrim, a heading-font headline overlay, and CTA buttons — replacing the old CSS/dots-pattern hero with mock UI panel images. The header is transparent/absolutely-positioned only on the home route (`header__area--transparent`, applied via `request()->routeIs('home')` in `header.blade.php`) so it overlays the hero image; it still turns solid black on scroll (existing `fixed-header` JS class) and on all other pages it keeps the normal solid black bar. Any future route-specific hero must follow the same "solid by default, transparent+absolute only where overlaying a hero image" pattern rather than making the header transparent globally.
- The homepage hero uses two `<img>` tags (`.hero__editorial__media--desktop`/`--mobile`) with a `max-width: 767px` CSS toggle, not a single responsive image, so desktop (`hero-banner.jpg`, coastal-lawn) and mobile (`hero-banner-mobile.jpg`, portrait photo) can show fully different images. The toggle rule must be written as `.hero__editorial__media img.hero__editorial__media--desktop` (class+tag), not just `.hero__editorial__media--desktop` (class only) — the existing base rule `.hero__editorial__media img { display: block; }` has higher specificity (0,1,1 vs 0,1,0) and will silently win over a lower-specificity `display: none`, making the media query appear to do nothing even though it's correctly applied.
- QuickPost's public homepage preloader (`preloader.blade.php`) was replaced from a plain animated site-name text reveal to a logo-based "luxury" animation: the actual `logo_white.png` wordmark fades/blurs in with a gold drop-shadow, a masked shimmer sweep passes over the logo shape (`-webkit-mask-image`/`mask-image: url(logo_white.png)`), and a thin gold rule draws in beneath it, all on a solid `#0a0a0a` background. Note: the theme's `--body-bg` CSS variable is a decoy — it's hardcoded to white (`0 0% 100%`) and unused for the actual dark look, which instead comes from `#0a0a0a` literals scattered through `custom.css`; any new full-screen/dark UI must reuse that literal, not `hsl(var(--body-bg))`.
- Platform-wide fonts (public frontend + admin panel) are **Poppins** for both body/UI and headings — `--heading-font`/`--body-font`/`--display-font` (the last in `custom.css`, aliasing `--heading-font`) all resolve to `"Poppins", sans-serif`. Headings are set to `font-weight: 700` (bold) rather than a separate typeface, per explicit user preference ("use Poppins bold and Poppins as the font throughout the platform"). Loaded via a single Google Fonts `@import` (weights 300/400/600/700/800 + italic 300/400) in `main.css` (public) and `admin.css` (admin); an earlier iteration used Cinzel for headings to match voxahouse.com but the user overrode that in favor of an all-Poppins stack — no other font import should be reintroduced without explicit instruction.
- Desktop (>991px) public header layout: `logo.png` (used only by the public header, not admin) was trimmed with ImageMagick to remove ~62% internal transparent padding baked into the vendor canvas — its CSS box size no longer maps directly to visible wordmark size, so any future logo resize should re-check the actual rendered size, not just the CSS `width`. The logo sits absolutely-positioned at the far left (`.header__logo--center{position:absolute;left:0}`); the left nav group (`.header__menu--left`) has a fixed `margin-left` reserving space for it so nav text isn't overlapped/hidden underneath. The "PULSE" animated wordmark (`.header__pulse`) occupies the header's true center via normal flex flow. Desktop-only `.hero__editorial__social` (a separate list in `home.blade.php`'s hero content, not the header's own `.header__social`) is hidden above 991px — it used to visually collide with the transparent home-page header and look like a header social-icon row.

## Product

- **QuickPost** (`/`) — a multi-platform social media post scheduler (vendor app), admin-only dashboard for now; not integrated with the main app's nav/SSO by design (scoped out of initial install). Rebranded as "Voxa House" — a black-background, cream-text, warm-gold-accent editorial admin theme (matching voxahouse.com), extended to the public frontend header/hero. `general_settings.site_name` in the DB drives the displayed name; the dark color theme itself is CSS-only (see Architecture decisions below), not DB-driven.

## User preferences

_Populate as you build — explicit user instructions worth remembering across sessions._

## Gotchas

- QuickPost's scheduled-post publisher and token-refresh/expiry checks only run when something hits `/quickpost/cron` and `/quickpost/cron/schedule-post`. There's no OS-level cron in this environment, so the artifact's dev run command now also launches `artifacts/quickpost/scheduler.sh`, a background loop that curls both routes every 60s. If you ever change the QuickPost run command, keep this loop (or an equivalent) or scheduled posts will silently never publish. The loop fires both routes immediately on startup (after waiting up to 30 s for PHP to be ready) before entering the 60 s cycle, so any post that fell due while the server was restarting is picked up right away rather than waiting a full minute. **Production note:** for a real deployment replace this bash loop entirely — wire `/cron` and `/cron/schedule-post` to a genuine external cron service (e.g. Replit Scheduled Deployments, GitHub Actions on a schedule, cron-job.org, or similar) so cron delivery is independent of server restarts and is never silently skipped.
- Fixed two real vendor bugs found while testing end-to-end: (1) `CronController::schedulePost()` filtered posts by `status == POST_SCHEDULE` but then only processed them `if ($status == POST_PUBLISHED)` — a condition that could never be true, so scheduled posts never actually published. (2) `checkPlanPlatform()` and `PostController::create()` compared lowercase route slugs (`twitter`) against capitalized `platforms.name` values (`Twitter`) with a plain `=`, which is case-sensitive on SQLite (MySQL's default collation is case-insensitive) — this blocked connecting any social account and composing any post. Both now use case-insensitive lookups.
- QuickPost's social platform connections (Facebook, Instagram, LinkedIn, Twitter/X, TikTok, YouTube) require real OAuth app credentials (client ID/secret + redirect URI) per platform, configured through the admin panel's Social Login settings (not `.env`, except TikTok/Instagram which also read `TIKTOK_CLIENT_ID`/`SECRET` and `INSTAGRAM_CLIENT_ID`/`SECRET` from `.env`). None are configured yet — connecting any account will fail with an OAuth error until real developer-app credentials are added for that specific platform.
- QuickPost payment gateways: the `gateways` table ships with ~15 seeded gateways (Stripe, PayPal, Razorpay, Flutterwave, etc.), but `gateway_currencies` (which actually exposes a gateway on the checkout page) is empty by default, so only "Wallet" shows up at checkout. An admin must add at least one currency per gateway (Admin → Payment Gateway) and enter real API keys before any plan can be purchased with real money. Note: the seeded Stripe gateway has a vendor demo test-mode key (`sk_test_...`) left over from the CodeCanyon package — replace it with your own Stripe keys before enabling it; don't rely on the vendor's demo account.
- End-to-end verified manually (registration → email/profile step → plan assignment → connect-account flow → compose/schedule a post → cron picks it up and attempts the real platform API call). Everything up to the external API call works; the actual publish/charge only succeeds once real per-platform OAuth apps and gateway credentials are added.

## Pointers

- See the `pnpm-workspace` skill for workspace structure, TypeScript setup, and package details
