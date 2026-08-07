# Compass Accounting ERP — books-laravel

Laravel 12 port of a legacy PHP accounting ERP. Authenticates against the legacy `login`/`login_type` tables, reads from the MySQL `acc` database (imported from the legacy system), and provides modern CRUD, GL posting, financial reports, and master-data management.

## Stack

- Laravel 12 / PHP 8.2
- MySQL (`acc` database — legacy data, 236 tables)
- Tailwind CSS + legacy static assets in `public/`

## Quick start (development)

```bash
composer install
cp .env.example .env
php artisan key:generate
# point .env at your MySQL `acc` database (or run php artisan migrate:fresh --seed for an empty DB)
php artisan migrate --force
php artisan serve --port=8001
```

Development test login: `jetus` / `patola123` (passwords are hashed via `auth:hash-legacy-passwords`).

## Running tests

```bash
# PHPUnit against MySQL acc_test (required — bare `php artisan test` targets empty sqlite)
vendor\bin\phpunit.bat -c phpunit.mysql.xml

# Playwright E2E (needs the dev server on 127.0.0.1:8001)
$env:E2E_USER='jetus'; $env:E2E_PASS='patola123'
cd e2e && npm install && node master-data.js
```

## Production

See **[DEPLOYMENT.md](DEPLOYMENT.md)** for the full runbook (config, install, cache, web server, backups, rollback).

## Security model

- Routes are gated by `legacy.permission:{flag}` middleware mapping to `login_type` columns (`accounting`, `trading`, `fixed_assets`, `hris`, `scheduling`); admins bypass.
- Navigation is filtered by the same flags.
- Login is rate-limited (5 attempts / 15 min); sessions are regenerated on login.
- Security headers (nosniff, frame, referrer, permissions) applied globally.
- Training-material uploads are stored under `storage/app` (outside the web root) and served through a secured download route.

## Project reports

- [Master Data, Configuration & Administration review](MASTER_DATA_REPORT.md)
- [Phase 6 confirmed-bug fixes](PHASE6_REPORT.md)
- [Reporting module](REPORTING_MODULE_REPORT.md)
- [Migration audit](MIGRATION_AUDIT_REPORT.md)
- [Feature parity](FEATURE_PARITY.md)

## License

The Laravel framework is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).
