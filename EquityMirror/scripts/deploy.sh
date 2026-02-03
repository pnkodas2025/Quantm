#!/bin/bash

# This script deploys the EquityMirror application to the server.

# Exit immediately if a command exits with a non-zero status.
set -e

# Define variables
APP_DIR="/var/www/EquityMirror"
GIT_REPO="https://github.com/pnkodas2025/Quantm.git"
BRANCH="main"

# Update the package list and install necessary packages
apt update
apt install -y git php php-cli php-mbstring php-xml php-mysql

# Clone the repository if it doesn't exist
if [ ! -d "$APP_DIR" ]; then
    git clone -b $BRANCH $GIT_REPO $APP_DIR
else
    cd $APP_DIR
    git pull origin $BRANCH
fi

# Navigate to the application directory
cd $APP_DIR

# Install Composer dependencies
if [ ! -f "vendor/autoload.php" ]; then
    curl -sS https://getcomposer.org/installer | php
    php composer.phar install
fi

# Run database migrations
php artisan migrate --force

# Set permissions
chown -R www-data:www-data $APP_DIR/storage
chown -R www-data:www-data $APP_DIR/bootstrap/cache

echo "Deployment completed successfully!"