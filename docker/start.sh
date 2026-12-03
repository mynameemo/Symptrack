#!/bin/sh
# Container start-up for Render: listen on Render's port, connect to the database, warm caches, start Apache.
set -e
cd /var/www/html

PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Managed MySQL services (e.g. Aiven) give you a CA certificate: paste its contents into DB_SSL_CA_PEM.
if [ -n "$DB_SSL_CA_PEM" ]; then
    printf '%s\n' "$DB_SSL_CA_PEM" > /tmp/db-ca.pem
    export MYSQL_ATTR_SSL_CA=/tmp/db-ca.pem
fi

php artisan storage:link --force || true
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
php artisan icons:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
