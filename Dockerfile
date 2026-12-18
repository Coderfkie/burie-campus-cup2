FROM php:8.3-apache

# Install the PHP MySQL extension and enable Apache URL rewriting
RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

# Copy the website source code
COPY . /var/www/html/

# Install the safe production database configuration
COPY config/database.example.php /var/www/html/config/database.php

# Set website permissions
RUN chown -R www-data:www-data /var/www/html

# Render provides the PORT environment variable
ENV PORT=10000

# Configure Apache to listen on Render's port
CMD ["bash", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]