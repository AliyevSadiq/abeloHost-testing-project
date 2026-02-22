#!/bin/sh
set -e

# Ensure Smarty compile/cache dirs are writable by php-fpm (www-data).
# This runs after the bind-mount is applied, so Dockerfile chmod is not enough.
mkdir -p /var/www/html/storage/smarty/compile \
         /var/www/html/storage/smarty/cache \
         /var/www/html/storage/smarty/config

chmod -R 777 /var/www/html/storage/smarty

exec "$@"
