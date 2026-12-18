#!/bin/bash
# ============================================================
# Script de déploiement EvalPro - evalpro.ujam54.com
# Usage : bash deploy.sh
# ============================================================
set -e

APP_DIR="/home/ubuntu/projets/evalpro"
echo "==> Déploiement EvalPro - $(date)"

cd "$APP_DIR"

# 1. Maintenance
php artisan down --retry=60

# 2. Pull dernier code
git pull origin main

# 3. Dépendances PHP (sans dev)
composer install --no-dev --optimize-autoloader --no-interaction

# 4. Build assets Vite
npm ci --silent
npm run build

# 5. Migrations
php artisan migrate --force

# 6. Vider et reconstruire les caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 7. Permissions
sudo chown -R ubuntu:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# 8. Reload PHP-FPM
sudo systemctl reload php8.4-fpm

# 9. Remise en ligne
php artisan up

echo "==> Déploiement terminé - $(date)"
