#!/usr/bin/env bash
set -e

echo "==============================================="
echo "  Cited - AI Visibility SaaS : local setup"
echo "==============================================="

command -v php >/dev/null || { echo "[X] PHP not found"; exit 1; }
php -r "exit(version_compare(PHP_VERSION,'8.3.0','>=')?0:1);" || { echo "[X] PHP 8.3+ required"; exit 1; }
echo "[OK] $(php -v | head -1)"

command -v composer >/dev/null || { echo "[X] Composer not found"; exit 1; }
command -v npm >/dev/null || { echo "[X] Node/npm not found"; exit 1; }

composer install --no-interaction
npm install

[ -f .env ] || { cp .env.example .env; echo "[OK] .env created"; }
php artisan key:generate --force

DB_NAME=$(grep -E '^DB_DATABASE=' .env | cut -d= -f2)
DB_USER=$(grep -E '^DB_USERNAME=' .env | cut -d= -f2)
DB_PASS=$(grep -E '^DB_PASSWORD=' .env | cut -d= -f2-)

if [ -n "$DB_PASS" ]; then
  mysql -u"$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
else
  mysql -u"$DB_USER" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
fi

php artisan migrate:fresh --seed --force
npm run build
php artisan storage:link 2>/dev/null || true

echo ""
echo "Setup complete. Run: php artisan serve"
echo "  Super admin:   admin@cited.in / password"
echo "  Agency tenant: demo@agency.in / password"
