#!/bin/bash
# init-db.sh - Ejecutar migraciones y seeders
set -e

echo "📦 Inicializando base de datos..."

# Esperar a que PostgreSQL esté listo (solo para Docker Compose)
# while ! nc -z $DB_HOST $DB_PORT; do
#   echo "⏳ Esperando PostgreSQL..."
#   sleep 2
# done

# Ejecutar migraciones
php artisan migrate --force --no-interaction

# Ejecutar seeders
php artisan db:seed --force --no-interaction

echo "✅ Base de datos inicializada con datos de prueba!"
