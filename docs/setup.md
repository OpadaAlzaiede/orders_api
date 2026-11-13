# Day 0: Setup

## Stack

- Laravel 13, PHP 8.4
- React 19 + Inertia 3 + TypeScript (official Laravel React starter kit), Tailwind 4
- Auth: Laravel Fortify. Kept **registration**, **password reset** and **password confirmation**. Dropped 2FA, passkeys and email verification so there is less inherited code to understand.
- MySQL 8.4 in Docker (`compose.yaml`), only the database for now. The full stack comes in week 6.

## Quality tooling

| Tool | Command | What it does |
| --- | --- | --- |
| Pest 5 | `php artisan test` | Test runner. The kit's PHPUnit tests were converted with Pest Drift. |
| Larastan (PHPStan) | `composer types:check` | Static analysis at level 7, with Laravel-aware types. |
| Laravel Pint | `composer lint` / `lint:check` | Code style (PSR-12 + Laravel preset). |
| Rector | `composer refactor` / `refactor:check` | Automated refactoring: PHP-version upgrades, Laravel upgrades, type declarations, dead code. |
| All together | `composer test` | Pint → Rector (dry run) → PHPStan → Pest. CI will run this in week 7. |

## Decisions

- **Why the starter kit's `dev-main` and not a tagged release:** the kit's only tags (v1.0.x) target Laravel 12. `laravel new` itself installs from `dev-main`.
- **Tests run on SQLite in memory for now** (`phpunit.xml`). They switch to the `order_api_testing` MySQL database in week 3, when concurrency and locking tests need real InnoDB behaviour.
- **PHP 8.4, not 8.5:** the local 8.5 build is an alpha.
- **MySQL container on host port 3307** (`FORWARD_DB_PORT` / `DB_PORT` in `.env`): a local mysqld already uses 3306.
- **Seeding 5M orders uses bulk inserts, not factories.** Factories do one `INSERT` per row plus Faker calls; at this size that's hours. The seeders build arrays and insert 2,000 orders per multi-row `INSERT`, one transaction per chunk. Factories remain for tests. Row counts are in `config/seeding.php` (`SEED_ORDERS=10000` for a quick run).

## Open TODOs

- [ ] Review and apply the first Rector run (`composer refactor:check` shows the diff: mostly `declare(strict_types=1)` and closure return types across 39 files).
