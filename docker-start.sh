#!/bin/bash
set -e

echo "🚀 INICIANDO MODO DESARROLLO LOCAL"

# 1. Config básica - Crear .env si no existe
if [ ! -f .env ]; then
    echo "📝 Creando .env..."
    cp .env.example .env
    php artisan key:generate --force
fi

# 2. LIMPIAR CACHES
echo "🧹 Limpiando cachés..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# 3. MIGRACIONES
if [ "$DB_CONNECTION" = "sqlite" ]; then
    echo "📊 Preparando base de datos..."
    mkdir -p database
    touch database/database.sqlite
    php artisan migrate --force --quiet
fi

# 4. CREAR ENLACE DE STORAGE
if [ ! -L "public/storage" ]; then
    echo "🔗 Creando enlace de storage..."
    php artisan storage:link || true
fi

# 5. Apache en puerto correcto
export PORT=${PORT:-8080}
echo "✅ SERVIDOR LISTO EN: http://localhost:${PORT}"
echo "✅ VITE DEV SERVER EN: http://localhost:5173"

# Usar puerto 8080 en Apache
sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf

# Iniciar Apache
exec apache2-foreground
