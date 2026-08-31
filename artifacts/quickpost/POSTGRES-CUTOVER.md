# QuickPost PostgreSQL cutover

## Source snapshot

The retained rollback source is:

- `database-seed.sqlite.gz` (deployment-safe compressed snapshot)
- Local working copy: `application/database/database.sqlite`
- Uncompressed seed SHA-256: `ac68f2457fcb2031468562c68b058fb26365cd61c3d6023ce1698074e200d335`
- Compressed seed SHA-256: `0894b5f9318e178ee1c1122e01452b788df0b7f7b8f38e9168194a90b1494d1e`
- 53 application tables
- 604 total SQLite rows before excluding disposable runtime data
- 601 rows imported into PostgreSQL

The compressed source remains unchanged after deployment startup. The
entrypoint expands it to a temporary file, the importer reads that file, and
the entrypoint removes it before serving requests.

## Startup behavior

`entrypoint-production.sh` configures Laravel from managed process environment
variables, selects PostgreSQL, and runs
`scripts/import-sqlite-to-postgres.php` before Laravel migrations. It does not
depend on ignored `.env` files.

The importer:

1. Acquires a PostgreSQL advisory lock so concurrent Autoscale starts cannot
   race. The same lock remains held through Laravel's migration phase.
2. Exits successfully when `quickpost_data_imports` contains a completed
   import marker.
3. Seeds an exact, completely empty schema pre-provisioned by Replit Publish
   without dropping or recreating those tables.
4. Refuses to touch any non-empty or structurally different unmarked database.
5. Recreates the actual vendor schema from SQLite when the target has no
   schema, rather than relying on the
   incomplete historical Laravel migrations.
6. Preserves IDs, timestamps, unique indexes, declared foreign keys, CHECK
   constraints, and Laravel migration history.
7. Leaves cache, sessions, queued jobs, failed jobs, and password-reset tokens
   empty.
8. Resets PostgreSQL identity sequences after inserting explicit IDs.
9. Records the source checksum and per-table imported row counts.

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