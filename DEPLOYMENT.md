# Deployment Runbook — books-laravel

Production deployment guide for the Compass Accounting ERP (Laravel 12, MySQL, PHP 8.2).

## Prerequisites (server)

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd` extensions
- Composer 2
- Node 20+ / npm (optional — only if you build Vite assets; the app falls back to CDN assets when no build exists)
- MySQL 8 / MariaDB 10.4+ with the existing `acc` database (imported legacy data) — or create it and run a fresh migrate

## 1. Get the code

```bash
git clone https://github.com/Gl3nnnn/accounting.git books-laravel
cd books-laravel
```

## 2. Configure

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:

| Variable | Value | Notes |
|---|---|---|
| `APP_ENV` | `production` | forces `debug=false` |
| `APP_DEBUG` | `false` | |
| `APP_URL` | `https://your-domain` or `http://lan-ip` | |
| `DB_DATABASE` | `acc` | keep existing data |
| `DB_USERNAME` / `DB_PASSWORD` | your MySQL credentials | |
| `APP_FORCE_HTTPS` | `true` if served over HTTPS | forces `https://` URLs + secure cookies |
| `LEGACY_PLAINTEXT_FALLBACK` | `false` | after `auth:hash-legacy-passwords` has run |
| `LOG_LEVEL` | `error` | |

## 3. Install & build

```bash
composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
npm install && npm run build        # optional — see note above
php artisan storage:link
```

## 4. Database

```bash
php artisan migrate --force         # idempotent; guarded so it is safe on the existing acc DB
php artisan auth:hash-legacy-passwords   # hash remaining plaintext login_pass values
php artisan migrate:status          # must show 0 pending
```

## 5. Cache

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

To invalidate after a deploy: `php artisan optimize:clear` (or the three `*:clear` commands).

## 6. Permissions

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache   # adjust user for your web server
```

## 7. Web server

Point the document root at `books-laravel/public`. All public URLs must reach `public/index.php` (mod_rewrite for Apache, `try_files` for Nginx). `.env` and everything above `public/` must never be web-served.

Apache vhost (XAMPP example):

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp2/htdocs/books1/books-laravel/public"
    <Directory "C:/xampp2/htdocs/books1/books-laravel/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Nginx:

```nginx
server {
    root /var/www/books-laravel/public;
    index index.php;
    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ { include fastcgi_params; fastcgi_pass unix:/run/php/php8.2-fpm.sock; fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name; }
}
```

Interim option (single machine, low traffic): `php artisan serve --host=0.0.0.0 --port=8001`

## 8. Health check

```bash
curl -f http://your-host/up       # returns 200 "OK"
```

Verify `APP_DEBUG=false`: visit a bad URL → generic 404 page, no stack trace.

## 9. Backups

Windows:

```powershell
.\scripts\backup.ps1 -Keep 14     # mysqldump acc + storage/app + public/uploads, rotated 14 days
```

Linux / cron (daily 02:00):

```cron
0 2 * * * mysqldump -u USER -pPASS --single-transaction acc | gzip > /var/backups/acc/$(date +\%F).sql.gz
```

`backups/` lives one level above the app root (outside the web tree). Restore = drop + import the dump + copy back `storage/app` and `public/uploads`.

## 10. Rollback

```bash
git pull && git log -1 --oneline   # note the deployed commit
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
```

To roll back a release: `git checkout <previous-tag>` and repeat; DB migrations are additive/idempotent so they do not need to be reverted.

## Notes

- No queue worker or cron scheduler is required (no queued jobs; sessions/cache use the database).
- Excel report exports (`.xlsx`) use PhpSpreadsheet, which requires the `zip` and `gd` PHP extensions. On XAMPP/Windows, enable `extension=zip` and `extension=gd` in `php.ini`, then restart Apache.
- `acc_test` / `acc_migtest` are development-only databases — never create them on production.
- E2E tests (`e2e/`) target a running app and are run manually; they are not part of the deploy.
