# Local setup — Windows + Laragon + VS Code

Complete walkthrough, ~15 minutes. Every command runs from the project root.

---

## 1. Install the three prerequisites

| Tool | Download | Notes |
|---|---|---|
| **Laragon** (Full) | https://laragon.org/download/ | Bundles Apache, MySQL, PHP |
| **Composer** | https://getcomposer.org/download/ | Use the Windows installer; point it at Laragon's PHP |
| **Node.js 20+ LTS** | https://nodejs.org | For Vite / Tailwind |

### Set PHP to 8.3 or newer — this is mandatory

Laravel 13 requires **PHP 8.3+**. Laragon often ships an older default.

1. Start Laragon → **Menu** (right-click the window) → **PHP** → **Version**
2. Pick **8.3** or **8.4**. If none is listed:
   - Download the **VS16/VS17 x64 Thread Safe** ZIP from https://windows.php.net/download/
   - Extract into `C:\laragon\bin\php\php-8.3.x-Win32-vs16-x64\`
   - Restart Laragon, then select it under Menu → PHP → Version
3. Verify: **Menu → Tools → Path → Add Laragon to Path**, open a new terminal, run:

```bash
php -v
```

You should see `PHP 8.3.x` or higher.

### Enable required PHP extensions

Laragon → **Menu → PHP → php.ini**. Make sure none of these lines has a leading `;`:

```ini
extension=pdo_mysql
extension=mbstring
extension=openssl
extension=tokenizer
extension=xml
extension=ctype
extension=curl
extension=fileinfo
extension=gd
extension=zip
extension=intl
```

Save, then **Menu → Apache → Reload** (or restart Laragon).

---

## 2. Put the project in place

Extract the project so it lands at:

```
C:\laragon\www\geosaas
```

Putting it under `www` lets Laragon auto-create the pretty URL `http://geosaas.test` (see step 7).

---

## 3. Run the setup script

Open Laragon → **Terminal** (bottom-right button), then:

```bash
cd C:\laragon\www\geosaas
setup.bat
```

The script checks your PHP version and extensions, installs dependencies, creates `.env`, generates the app key, creates the database, migrates, seeds demo data, and builds the frontend. It stops with a clear message if anything is missing.

<details>
<summary><strong>Prefer to do it manually?</strong></summary>

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Create the database — Laragon → **Menu → MySQL → phpMyAdmin**, or:

```bash
mysql -u root -e "CREATE DATABASE geosaas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Then:

```bash
php artisan migrate:fresh --seed
npm run build
php artisan storage:link
```
</details>

---

## 4. Confirm the database settings

Laragon's MySQL default is user `root` with an **empty** password, which is what `.env.example` already uses:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=geosaas
DB_USERNAME=root
DB_PASSWORD=
```

If you set a MySQL root password during install, put it in `DB_PASSWORD`.

---

## 5. Start it

```bash
php artisan serve
```

Open **http://localhost:8000**

| Role | Email | Password |
|---|---|---|
| Super admin | `admin@cited.in` | `password` |
| Agency tenant | `demo@agency.in` | `password` |

The seeder creates a demo brand (Minimalist) with 20 prompts, 160 runs, 921 citations, 7 work orders and 45 days of AI traffic — so nothing is empty on first login.

### Working on the frontend?

Run Vite in a **second terminal** so Tailwind changes hot-reload:

```bash
npm run dev
```

Leave `php artisan serve` running in the first one. Without `npm run dev` the app still works — it just uses the last `npm run build` output.

---

## 6. Open in VS Code

```bash
code .
```

VS Code will prompt to install the recommended extensions (they're in `.vscode/extensions.json`). Accept — the important ones are:

- **Laravel** (official) — routes, views, config navigation
- **Intelephense** — PHP intellisense
- **Laravel Blade Snippets** — Blade syntax highlighting
- **Tailwind CSS IntelliSense** — class autocomplete, already configured for Blade
- **MySQL** (cweijan) — browse the database inside the editor

### Built-in tasks

Press **Ctrl+Shift+B** to launch `php artisan serve` and `npm run dev` together. Or **Ctrl+Shift+P → Tasks: Run Task**:

- Start dev (serve + vite)
- Fresh DB + seed
- Run tests
- Clear all caches

### If Intelephense can't find PHP

Open `.vscode/settings.json`, uncomment the last line and correct the path:

```json
"php.validate.executablePath": "C:\\laragon\\bin\\php\\php-8.3\\php.exe"
```

---

## 7. Optional: pretty URL

Laragon → **Menu → Apache → Reload**. It auto-detects `www\geosaas` and serves it at:

```
http://geosaas.test
```

If it 404s, point the document root at `/public`: Laragon → **Menu → Apache → sites-enabled → geosaas.test.conf**, and set `DocumentRoot "C:/laragon/www/geosaas/public"`.

Then update `.env`:

```env
APP_URL=http://geosaas.test
```

---

## 8. Optional: Xdebug

1. Download the matching DLL from https://xdebug.org/wizard (paste your `php -i` output there)
2. Drop it in `C:\laragon\bin\php\php-8.3\ext\`
3. Add to `php.ini`:

```ini
[xdebug]
zend_extension=xdebug
xdebug.mode=debug
xdebug.start_with_request=trigger
xdebug.client_port=9003
```

4. Restart Laragon. In VS Code press **F5** → *Listen for Xdebug*. The launch config is already committed.

---

## Troubleshooting

**`could not find driver`**
`pdo_mysql` is disabled. Enable it in `php.ini` and reload Apache.

**`SQLSTATE[HY000] [1045] Access denied for user 'root'`**
Wrong `DB_PASSWORD` in `.env`. Laragon's default is empty.

**`SQLSTATE[HY000] [2002] No connection could be made`**
MySQL isn't running. Hit **Start All** in Laragon.

**`Please provide a valid cache path`**
```bash
mkdir storage\framework\cache\data storage\framework\sessions storage\framework\views
```

**Styles look broken / unstyled**
```bash
npm run build
```

**`Vite manifest not found`**
Same fix — you need at least one `npm run build`, or have `npm run dev` running.

**Changed `.env` but nothing happened**
```bash
php artisan optimize:clear
```

**`Class "Redis" not found`**
Not needed. Keep `CACHE_STORE=database` and `QUEUE_CONNECTION=database` as shipped.

**Composer memory limit**
```bash
set COMPOSER_MEMORY_LIMIT=-1
composer install
```

---

## Everyday commands

```bash
php artisan serve                 # start the app
npm run dev                       # Vite hot reload
php artisan migrate:fresh --seed  # reset database to demo state
php artisan test                  # 58 tests
php artisan optimize:clear        # clear all caches
php artisan tinker                # REPL
php artisan schedule:work         # run scheduled sweeps locally
```

---

## Important: notifications stay silent locally

With `APP_ENV=local`, **no email or WhatsApp message is ever delivered**, even if you paste real SMTP or Meta credentials into the admin panel. Every message is fully rendered and written to **Admin → Notifications → Delivery log** with status `simulated`, so you can review exactly what a customer would receive.

Going live needs two deliberate changes:
1. `APP_ENV=production` in `.env`
2. **Admin → Settings → Notification delivery → Live**

That's intentional — it means a half-finished template can never reach a real customer during development.

Similarly, `GEO_DRIVER=mock` means AI sweeps cost nothing and use generated data. Switching to `live` in **Admin → Settings → AI engine keys** spends real money on every sweep.
