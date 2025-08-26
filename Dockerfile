FROM richarvey/nginx-php-fpm:latest

# Set PHP upload limits
RUN echo "post_max_size = 25M" >> /usr/local/etc/php/conf.d/uploads.ini && \
    echo "upload_max_filesize = 25M" >> /usr/local/etc/php/conf.d/uploads.ini

# Install Node.js
RUN apk add --no-cache nodejs npm

# Set working directory
WORKDIR /var/www/html

# Copy package files first (for better caching)
COPY package.json package-lock.json ./

# Install dependencies
RUN npm ci

# Copy all project files
COPY . .

# Build frontend assets - make sure this creates the manifest
RUN npm run build && ls -la public/build/

# Copy nginx config
COPY conf/nginx/nginx-file.conf /etc/nginx/nginx.conf

# ✅ Debug: Print Nginx main config after copying
RUN echo "==== NGINX MAIN CONFIG ====" && cat /etc/nginx/nginx.conf

# ✅ Debug: Print Nginx site-enabled config if it exists
RUN echo "==== NGINX SITE CONFIG ====" && \
    [ -f /etc/nginx/sites-enabled/default ] && cat /etc/nginx/sites-enabled/default || echo "No default site config"

# Ensure PHP-FPM socket directory exists
RUN mkdir -p /var/run && chown -R www-data:www-data /var/run

# ✅ Debug: Check PHP-FPM socket directory contents
RUN echo "==== CHECK PHP-FPM SOCKET PATH ====" && \
    ls -l /var/run/php || echo "/var/run/php does not exist"

# Create Laravel storage directories if they don't exist
RUN mkdir -p /var/www/html/storage/app/public \
             /var/www/html/storage/app/public/livewire-tmp \
             /var/www/html/storage/framework/cache \
             /var/www/html/storage/framework/sessions \
             /var/www/html/storage/framework/views \
             /var/www/html/storage/logs

# Set proper permissions for storage
RUN chown -R www-data:www-data /var/www/html/storage
RUN chmod -R 775 /var/www/html/storage

# Create storage symlink for public disk
RUN php artisan storage:link || true

# Create bootstrap/cache directory and set permissions
RUN mkdir -p /var/www/html/bootstrap/cache && \
    chown -R www-data:www-data /var/www/html/bootstrap/cache && \
    chmod -R 775 /var/www/html/bootstrap/cache

# Laravel environment settings
ENV SKIP_COMPOSER=1
ENV PHP_ERRORS_STDERR=1
ENV RUN_SCRIPTS=1
ENV REAL_IP_HEADER=1

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr
ENV WEBROOT=/var/www/html/public
ENV COMPOSER_ALLOW_SUPERUSER=1
ENV VITE_BUILD_PATH=build/.vite

# Expose the port
EXPOSE 8080

CMD ["/start.sh"]