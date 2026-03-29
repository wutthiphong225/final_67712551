FROM php:8.2-apache

# Install required PDO MySQL extension
RUN docker-php-ext-install pdo_mysql

# Enable Apache mod_rewrite (for clean URLs if needed)
RUN a2enmod rewrite

# Ensure Apache user owns the web root
RUN chown -R www-data:www-data /var/www/html

WORKDIR /var/www/html
