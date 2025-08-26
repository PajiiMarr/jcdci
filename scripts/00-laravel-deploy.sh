#!/usr/bin/env bash

# Start PHP-FPM if not running
if ! pgrep "php-fpm" > /dev/null; then
    echo "Starting PHP-FPM..."
    php-fpm -D
fi

echo "Running composer install..."
composer install --no-dev --optimize-autoloader --no-interaction --working-dir=/var/www/html

cd /var/www/html

echo "Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

echo "Publishing Livewire config and assets..."
php artisan livewire:publish --config --assets

echo "Fixing storage and bootstrap/cache permissions..."
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "Creating storage symlink..."
rm -f public/storage
php artisan storage:link

echo "Ensuring livewire temporary upload directory exists..."
mkdir -p storage/app/public/livewire-tmp
chown -R www-data:www-data storage/app/public
chmod -R 775 storage/app/public

echo "Updating PHP upload limits..."
echo "upload_max_filesize=100M" > /usr/local/etc/php/conf.d/uploads.ini
echo "post_max_size=100M" >> /usr/local/etc/php/conf.d/uploads.ini

echo "Setting APP_URL dynamically..."
# Render provides RENDER_EXTERNAL_URL as an env var
if [ -n "$RENDER_EXTERNAL_URL" ]; then
  sed -i "s|^APP_URL=.*|APP_URL=${RENDER_EXTERNAL_URL}|" .env
  echo "APP_URL set to ${RENDER_EXTERNAL_URL}"
fi

echo "Caching config..."
php artisan config:cache

echo "Caching routes..."
php artisan route:cache

echo "Running fresh migrations..."
php artisan migrate:fresh --force

echo "Installing Node modules and building assets..."
rm -rf public/build 
npm install
npm run build

echo "Clearing and rebuilding views..."
php artisan view:clear

php artisan flux:publish button
php artisan flux:publish modal

echo "Deployment completed!"
