---
name: QuickPost PostgreSQL bootstrap
description: Why QuickPost's first PostgreSQL schema must come from its SQLite database rather than replaying historical Laravel migrations.
---

For the initial QuickPost PostgreSQL bootstrap, treat the retained SQLite
schema and Laravel's recorded migration history as the source of truth. Do not
replay the historical Laravel migration files into an empty database and assume
the result matches the application.

**Why:** The legacy vendor schema predates the migration set. Several required
columns exist in SQLite but are absent from the historical create-table
migrations, so a clean migration replay fails on later data migrations and
would produce an incompatible application schema.

**How to apply:** Bootstrap an empty target through the guarded SQLite-to-
PostgreSQL importer. Once that import has preserved the `migrations` table,
apply new Laravel migrations normally. Never rerun the one-time import over a
non-empty target.

Production startup dependencies must be tracked deployment assets. In
particular, do not make the entrypoint depend on `.env.production` or a raw
`.sqlite` file covered by `.gitignore`; configure Laravel from managed process
environment variables and package any one-time seed in a non-ignored format.

**Why:** Replit deployment builds exclude ignored files. Depending on one makes
the process exit before binding its port, which surfaces as an Autoscale
readiness timeout rather than a useful application error.

**How to apply:** Before publishing an entrypoint change, use `git check-ignore`
on every file it reads, then cold-start the exact production command from an
empty target and verify the expected port opens.