# Artifacts Monorepo

A pnpm monorepo hosting multiple independent artifacts (apps/services) behind a shared reverse proxy.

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
- `artifacts/quickpost/` — standalone vendor PHP/Laravel 12 app ("QuickPost - Multiplatform Social Media Scheduler"), served via `php -S` with a custom `router.php`. Own SQLite DB at `artifacts/quickpost/application/database/database.sqlite`, isolated from the main Postgres DB. Preview path `/quickpost`; admin panel at `/quickpost/admin` (default creds `admin`/`admin` — change before any real use).

## Architecture decisions

- QuickPost runs on SQLite instead of MySQL/MariaDB: a real MySQL server wasn't reliably startable in this sandbox, and the app's own migrations are incomplete (the real schema lives in a vendor-provided MySQL dump). Schema + seed data were converted from that dump; a few MySQL-only SQL functions (`MONTHNAME`, `MONTH`, `YEAR`, `DAYNAME`) are shimmed via SQLite PDO user-defined functions in `AppServiceProvider::boot()`.

## Product

- **QuickPost** (`/quickpost`) — a multi-platform social media post scheduler (vendor app), admin-only dashboard for now; not integrated with the main app's nav/SSO by design (scoped out of initial install).

## User preferences

_Populate as you build — explicit user instructions worth remembering across sessions._

## Gotchas

_Populate as you build — sharp edges, "always run X before Y" rules._

## Pointers

- See the `pnpm-workspace` skill for workspace structure, TypeScript setup, and package details
