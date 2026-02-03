FROM php:8.1-apache

# Install necessary extensions
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set the working directory
WORKDIR /var/www/html

# Copy the application files
COPY ./app /var/www/html/app
COPY ./public /var/www/html/public
COPY ./config /var/www/html/config
COPY ./database /var/www/html/database
COPY ./resources /var/www/html/resources
COPY ./routes /var/www/html/routes
COPY ./tests /var/www/html/tests
COPY ./docs /var/www/html/docs
COPY ./storage /var/www/html/storage
COPY ./scripts /var/www/html/scripts
COPY ./docker /var/www/html/docker
COPY ./.env.example /var/www/html/.env

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Install dependencies
RUN composer install --no-interaction --prefer-dist

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]