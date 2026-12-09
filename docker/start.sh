#!/bin/sh
set -e

echo "Iniciando aplicacion Laravel..."
php artisan config:clear

echo "Ejecutando migraciones..."
php artisan migrate --force

echo "Preparando configuracion..."
php artisan config:cache

echo "Iniciando servidor Apache..."
exec apache2-foreground