---
name: Running a legacy MySQL-oriented Laravel app on SQLite
description: Approach for standing up a CodeCanyon-style Laravel app that ships a MySQL dump and MySQL-only SQL, when a real MySQL/MariaDB server isn't reliably provisionable in the sandbox.
---

Some vendor Laravel apps ship incomplete/stub migrations and put the real, authoritative schema + seed data only in a `Database/*.sql` MySQL dump. In that situation:

1. Treat the SQL dump as the source of truth for schema, not the migrations — migrations may create tables with missing columns/keys that only the dump's `ALTER TABLE ADD ...` statements complete.
2. Run `php artisan migrate` first (for Laravel-internal tables: `cache`, `jobs`, `sessions`, `password_reset_tokens`, `migrations`, etc.), then DROP + recreate every dump-defined table from the converted dump, then run the dump's INSERT statements (skip `migrations` table inserts).
3. A MySQL→SQLite dump converter needs to handle: stripping comments, splitting statements while respecting quoted strings, converting types (bigint/int/tinyint→INTEGER, varchar/text/mediumtext/longtext→TEXT, decimal/double→REAL, enum→TEXT, timestamp/datetime→DATETIME), stripping UNSIGNED/CHARACTER SET/COLLATE/COMMENT/`ON UPDATE CURRENT_TIMESTAMP`, converting `ADD UNIQUE KEY` to `CREATE UNIQUE INDEX`, and unescaping MySQL string literals (`\'`→`''`, `\\`, `\n`, etc.) before INSERT.
4. Watch out for regex type-conversion order bugs: replacing `int` after `bigint` can double-match (e.g. `bigint` → `INTEGER` → then `int` pattern matches inside "INTEGER" again, producing "INTEGEREGER"). Use negative lookbehind or do bigint/tinyint/smallint before the generic `int` pass, and exclude already-converted output.
5. Vendor raw SQL may call MySQL-only functions (`MONTHNAME()`, `MONTH()`, `YEAR()`, `DAYNAME()`, `DATE_FORMAT()`) inside `selectRaw`/`whereRaw`. Register PDO user-defined functions via `$pdo->sqliteCreateFunction()` in a service provider boot method (gated on `DB::connection()->getDriverName() === 'sqlite'`) to shim these rather than rewriting every query.
6. A real MariaDB/MySQL server may not be reliably startable in this sandbox (`mariadb-install-db`/`mariadbd --bootstrap` can fail with a nondeterministic syscall sandbox error) — SQLite + the above shims is a viable fallback for getting a legacy app running end-to-end.

**Why:** this saves re-discovering the dump-vs-migration precedence and regex/date-function pitfalls each time a similar legacy PHP app needs to be stood up without a full MySQL server.

**How to apply:** whenever installing a CodeCanyon/vendor Laravel (or similar ORM-based) app as a standalone Replit artifact and MySQL provisioning isn't available or reliable.
