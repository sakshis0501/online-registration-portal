
FROM php:8.4-apache

# Enable Apache rewrite module
RUN a2enmod rewrite

# Copy application files into Apache web directory
COPY . /var/www/html/

# Set the correct permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
