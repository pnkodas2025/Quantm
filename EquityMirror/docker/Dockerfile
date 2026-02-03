FROM php:8.3-apache

# Install necessary extensions
RUN docker-php-ext-install pdo pdo_mysql

# Install system tools and zip extension required by Composer
RUN apt-get update && apt-get install -y git unzip zip libzip-dev && docker-php-ext-install zip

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
# Copy the actual .env (local override)
COPY ./.env /var/www/html/.env

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy composer files so install can run in the container
COPY ./composer.json /var/www/html/composer.json
COPY ./composer.lock /var/www/html/composer.lock

# Install dependencies without running project scripts (no artisan)
RUN composer install --no-interaction --prefer-dist --no-scripts

# Set permissions
RUN mkdir -p /var/www/html/bootstrap/cache && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]