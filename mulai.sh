#!/bin/sh
# Dijalankan setiap container menyala: siapkan database, lalu nyalakan web server.
export DB_URL="${DATABASE_URL_UNPOOLED:-${DATABASE_URL:-$POSTGRES_URL}}"
if [ -z "$DB_URL" ]; then echo "Database belum disambungkan ke project Vercel."; exit 1; fi

php artisan migrate --seed --force || exit 1

exec frankenphp run --config /etc/frankenphp/Caddyfile
