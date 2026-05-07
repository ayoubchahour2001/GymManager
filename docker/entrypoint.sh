#!/bin/sh
set -e

mkdir -p /var/www/html/logs

chown www-data:www-data /var/www/html/logs 2>/dev/null || true
chmod 777 /var/www/html/logs

exec docker-php-entrypoint "$@"
