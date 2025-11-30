FROM docker.io/library/php:8.2-apache

# Instalar dependencias necesarias para PostgreSQL
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

# Ajustar permisos del directorio web
RUN chown -R www-data:www-data /var/www/html
