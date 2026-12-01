
FROM php:8.2-apache

# Installer l'extension MySQLi
RUN docker-php-ext-install mysqli

# Activer les modules Apache
RUN a2enmod headers

# Copier les fichiers PHP
COPY . /var/www/html/

EXPOSE 80
