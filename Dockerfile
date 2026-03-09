FROM php:8.2-apache

# Extensions PHP nécessaires
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Activer rewrite
RUN a2enmod rewrite

# Configuration Apache
COPY apache.conf /etc/apache2/sites-available/000-default.conf

# Copier le code PHP
COPY ./site/ /var/www/html/

# Permissions
RUN chown -R www-data:www-data /var/www/html/public
RUN chmod -R 755 /var/www/html/public

EXPOSE 80
