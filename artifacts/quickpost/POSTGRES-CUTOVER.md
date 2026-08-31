# QuickPost PostgreSQL cutover

## Source snapshot

The retained rollback source is:

- `application/database/database.sqlite`
- SHA-256 at the final rehearsal: `cd95fcfc982f5c521339379912d3176fa6d5aec4373b07722f26636061042d6b`
- 53 application tables
- 598 total SQLite rows before excluding disposable runtime data
- 595 rows imported into PostgreSQL

The source file remains unchanged after deployment startup. The importer reads
it only when bootstrapping an empty PostgreSQL database.

## Startup behavior

`entrypoint-production.sh` selects PostgreSQL for the production process and
runs `scripts/import-sqlite-to-postgres.php` before Laravel migrations.
It also forces `SESSION_DRIVER=database` and `SESSION_CONNECTION=pgsql`.
Autoscale instances must never use file-backed sessions: a login page and its
POST can reach different instances, causing Laravel to return 419 when the CSRF
session is unavailable on the second instance.

The importer:

1. Acquires a PostgreSQL advisory lock so concurrent Autoscale starts cannot
   race. The same lock remains held through Laravel's migration phase.
2. Exits successfully when `quickpost_data_imports` contains a completed
   import marker.
3. Refuses to touch a non-empty, unmarked PostgreSQL database.
4. Recreates the actual vendor schema from SQLite, rather than relying on the
   incomplete historical Laravel migrations.
5. Preserves IDs, timestamps, unique indexes, declared foreign keys, CHECK
   constraints, and Laravel migration history.
6. Leaves cache, sessions, queued jobs, failed jobs, and password-reset tokens
   empty.
7. Resets PostgreSQL identity sequences after inserting explicit IDs.
8. Records the source checksum and per-table imported row counts.

After the one-time import, `php artisan migrate --force` applies only future
Laravel migrations.

## Rehearsal results

- PostgreSQL 16 schema created successfully.
- All 53 source tables were recreated.
- Every retained table count matched SQLite.
- Laravel recognized all 26 existing migrations.
- The importer became a no-op on repeated execution.
- Two concurrent startup attempts serialized successfully through both import
  and migration phases.
- Conflicting `DB_URL` and `DATABASE_URL` values fail closed before connecting.
- Registration, profile completion, logout, login, and dashboard access passed
  the 14-step auth smoke test against PostgreSQL.
- Existing-user authentication, dashboard support-link rendering, blog JSON
  search, and deposit month aggregation passed against PostgreSQL.

## Rollback

Use rollback only before accepting PostgreSQL as the live source of truth.
Switching back later would discard any newer PostgreSQL-only writes.

1. Stop writes or place the app in maintenance mode.
2. Preserve a PostgreSQL backup made after the cutover.
3. Remove the production `DB_CONNECTION=pgsql` export from
   `entrypoint-production.sh`.
4. Remove the importer and migration startup calls from that entrypoint.
5. Republish with the retained `application/database/database.sqlite` file.
6. Verify user/admin login and record counts before reopening writes.

Once PostgreSQL has accepted live writes, prefer restoring a PostgreSQL backup
or fixing forward instead of reverting to the older SQLite snapshot.