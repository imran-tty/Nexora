FROM php:8.2-apache

# Enable SQLite PDO driver and Apache rewrite
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite

# Copy your project files into Apache's web root
COPY . /var/www/html/

# Ensure Apache can read/write the SQLite database folder
RUN mkdir -p /var/www/html/database && chown -R www-data:www-data /var/www/html/database