#!/bin/sh
set -eu
PORT="${PORT:-8080}"
case "$PORT" in *[!0-9]*|'') echo "Invalid PORT"; exit 1;; esac
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf
php /var/www/html/bin/init_database.php
exec apache2-foreground
