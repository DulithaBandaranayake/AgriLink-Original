# AgriLink — Team Developer README

This repository contains AgriLink, a Laravel-based marketplace for farmers and buyers. This README is focused on what collaborators need to get the project running, test, and contribute quickly.

## Quick overview
- Framework: Laravel
- Language: PHP (8.x recommended)
- Frontend: Blade + Tailwind CSS, Chart.js for charts
- Database: SQLite by default for development (Eloquent ORM)
- Storage: `public` disk for uploaded images

## Prerequisites
- PHP 8.1+ with common extensions (pdo_sqlite, mbstring, openssl, tokenizer, xml)
- Composer
- Node.js + npm (or pnpm)
- SQLite (or a DB of your choice)

## Local setup
1. Clone the repo:

```bash
git clone <repo-url> agrilink
cd agrilink
```

2. Install PHP and JS dependencies:

```bash
composer install
npm install
```

3. Copy .env and generate an app key:

```bash
cp .env.example .env
php artisan key:generate
```

4. Create local SQLite file (don't use this):

```bash
mkdir -p database
touch database/database.sqlite
```

5. Run migrations and seeders (demo seeder included):

```bash
php artisan migrate --seed
```

6. Create storage symlink so uploaded images are served:

```bash
php artisan storage:link
```

7. Build frontend assets (development):

```bash
npm run dev
```

8. Start the app:

```bash
php artisan serve
# visit http://127.0.0.1:8000
```

## Useful routes
- Home: `/`
- My products (seller): `/my-products`
- Add product: `/products/create`
- Edit profile: `/profile/edit` (includes profile photo upload and delete-account)
- Forecasting page: `/forecast` (client uses `/forecast/data` API endpoint)

## Demo data & forecasting
- The project includes `ForecastDemoSeeder` to populate demo products (e.g., Tomato, Potato) and sample orders so charts and forecasting show meaningful numbers.
- To (re)seed demo data locally: `php artisan db:seed --class=ForecastDemoSeeder` (CAUTION: don't run on production DBs).

## Account deletion
- The Profile Edit page contains a delete account button that issues `DELETE /profile`.
- For production, we recommend adding a password confirmation or implementing soft-deletes instead of immediate permanent deletion.

## Tests
- Run PHPUnit tests:

```bash
php artisan test
```

## Contributing guidelines (team)
- Branch from `main` (or `develop` if your workflow uses it): `git checkout -b feat/your-feature`
- Keep commits small and focused; write clear PR descriptions and include screenshots where relevant
- Run tests and linters locally before opening PRs
- Use Eloquent and route model binding where appropriate and keep controller methods small; extract validation into FormRequest classes when logic grows

## Developer notes
- Forecasting uses the Open‑Meteo API (no API key). See `app/Http/Controllers/ForecastController.php` for logic and fallbacks.
- The client-side forecast page fetches `/forecast/data` publicly; the page itself is behind auth.
- If an AJAX endpoint returns 302 -> /login, the route may still be inside the `auth` middleware — move the endpoint out of the group if it should be public.

## Troubleshooting
- Uploaded images not showing? Run:

```bash
php artisan storage:link
```

- DB errors with migrations: make sure `database/database.sqlite` exists and `.env` DB connection points to sqlite (or configure your DB credentials).

### Adjust PHP upload limits (Windows)

If you run the app on Windows (using `php artisan serve`, XAMPP, WAMP, or IIS) you may need to increase PHP's `upload_max_filesize` and `post_max_size` to accept larger file uploads (for example, KYC documents). The steps below cover the common local setups.

1) Find the loaded php.ini and current values (PowerShell or CMD):

PowerShell / CMD (works if `php` is on PATH):
```powershell
php --ini
php -r "echo 'SAPI: '.php_sapi_name().PHP_EOL; echo 'Loaded: '.php_ini_loaded_file().PHP_EOL; echo 'post_max_size='.ini_get('post_max_size').PHP_EOL; echo 'upload_max_filesize='.ini_get('upload_max_filesize').PHP_EOL;"
```

2) Back up the php.ini file reported by the previous command.

PowerShell:
```powershell
Copy-Item -Path "C:\path\to\php.ini" -Destination "C:\path\to\php.ini.bak"
```

Command Prompt (cmd.exe):
```bat
copy "C:\path\to\php.ini" "C:\path\to\php.ini.bak"
```

3) Edit the php.ini (open it in Notepad / VS Code) and update these values to values large enough for your needs. Example values that allow big uploads:

```
post_max_size = 128M
upload_max_filesize = 64M
memory_limit = 256M
```

4) Restart the server process so PHP reads the new ini:
- If you use `php artisan serve` (CLI): stop it (Ctrl+C) and start again:
```powershell
# stop the running serve process with Ctrl+C, then
php artisan serve
```
- If you use XAMPP: open the XAMPP control panel and click Stop/Start on Apache.
- If you use WAMP: click the tray icon and choose Restart All Services (or stop/start Apache).
- If you use IIS: run an elevated command prompt and run `iisreset`.

5) Verify the new values (repeat step 1) to ensure PHP is now reporting the updated limits:
```powershell
php -r "echo 'post_max_size='.ini_get('post_max_size').PHP_EOL; echo 'upload_max_filesize='.ini_get('upload_max_filesize').PHP_EOL;"
```

Notes:
- `php artisan serve` uses the PHP CLI configuration (for example `php\php.ini` inside your PHP for Windows or the ini shown by `php --ini`). If you edited the wrong php.ini (for example the Apache one when using `php artisan serve`), the CLI server will still use the CLI ini.
- On Windows, using XAMPP/WAMP/Bitnami stacks usually means editing the PHP ini inside that stack (e.g., `C:\xampp\php\php.ini`).
- If you still get a 413/"Content Too Large" after increasing PHP limits, also ensure the webserver (nginx) or proxy has an appropriate limit (`client_max_body_size` for nginx — not applicable to plain Windows Apache setups unless configured).


## Contacts / support
- For questions, post in the team chat and tag `@backend` or `@devs`. For urgent setup issues, ping the project maintainers.

---

Thanks — keep PRs small and descriptive; that speeds up reviews and reduces merge conflicts.
