#!/bin/bash
set -e

cd /var/www/html

# Η βάση είναι ήδη έτοιμη λόγω του healthcheck στο docker-compose
mkdir -p storage/app/public storage/app/private

echo "Running migrations..."
php artisan migrate --force

echo "Seeding database..."
php artisan db:seed --force || echo "WARNING: seeding failed, continuing."

# Μετά τις εντολές artisan, που τρέχουν ως root
chown -R www-data:www-data storage bootstrap/cache

# Εκκίνηση Apache
exec apache2-foreground
