#!/bin/bash
set -e


cp .env.example .env
composer install

chmod -R 777 /var/www/storage

php artisan key:generate

# Run Laravel migrations
php artisan migrate:fresh --seed
php artisan migrate:fresh --env=testing



# Clear Laravel config/routes/views
php artisan optimize:clear

# Run Auto Documenter
php artisan scribe:generate

# Cache Laravel config/routes/views
php artisan optimize

# Start PHP-FPM
php-fpm
