FROM php:8.2-apache

# Copy the project into Apache's web root
COPY . /var/www/html/

# Apache listens on port 80
EXPOSE 80
