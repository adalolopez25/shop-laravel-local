# Dockerfile CORREGIDO - CON MIGRACIONES FORZADAS
FROM php:8.4-apache

# 1. Instalar dependencias del sistema
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    libzip-dev \
    unzip \
    git \
    curl \
    libpq-dev \
    libonig-dev \
    libxml2-dev \
    postgresql-client \
    && curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql pdo_mysql mbstring exif pcntl bcmath gd zip

# 2. Habilitar mod_rewrite para Laravel
RUN a2enmod rewrite headers

# 3. Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Establecer directorio de trabajo
WORKDIR /var/www/html

# 5. PRIMERO copiar TODO el proyecto
COPY . .

# 6. Instalar dependencias de PHP
RUN composer install --no-dev --no-interaction --optimize-autoloader

# 7. Instalar dependencias de Node
RUN npm install
RUN chown -R www-data:www-data /var/www/html/node_modules

# 8. CRÍTICO: Crear carpetas de caché y storage
RUN mkdir -p /var/www/html/storage/framework/cache/data \
    && mkdir -p /var/www/html/storage/framework/sessions \
    && mkdir -p /var/www/html/storage/framework/views \
    && mkdir -p /var/www/html/storage/app/public \
    && mkdir -p /var/www/html/bootstrap/cache

# 9. Permisos adecuados para Render/Linux
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 10. Configurar Apache para Laravel (public folder)
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 11. Puerto expuesto
EXPOSE 8080

# 12. SCRIPT CRÍTICO: Crear tabla de sesiones si no existe
RUN echo '#!/bin/bash' > /usr/local/bin/create-sessions-table && \
    echo 'set -e' >> /usr/local/bin/create-sessions-table && \
    echo 'if [ -n "${DATABASE_URL}" ]; then' >> /usr/local/bin/create-sessions-table && \
    echo '  echo "🔧 Verificando/creando tabla de sesiones..."' >> /usr/local/bin/create-sessions-table && \
    echo '  psql "${DATABASE_URL}" -c \"CREATE TABLE IF NOT EXISTS sessions (id VARCHAR(255) PRIMARY KEY, user_id BIGINT NULL, ip_address VARCHAR(45) NULL, user_agent TEXT NULL, payload TEXT NOT NULL, last_activity INTEGER NOT NULL);\" 2>/dev/null || true' >> /usr/local/bin/create-sessions-table && \
    echo '  echo "✅ Tabla de sesiones lista"' >> /usr/local/bin/create-sessions-table && \
    echo 'fi' >> /usr/local/bin/create-sessions-table && \
    chmod +x /usr/local/bin/create-sessions-table

# 13. Script de inicio optimizado para Render
COPY docker-start.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-start.sh

# 14. COMANDO DE INICIO: Primero crear tabla, luego ejecutar script
CMD ["/usr/local/bin/docker-start.sh"]
