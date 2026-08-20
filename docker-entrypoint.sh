#!/bin/bash
set -e

# Configure Apache port if dynamically provided (e.g. Render, Heroku)
if [ -n "$PORT" ]; then
    sed -i "s/80/$PORT/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf
fi

# Ensure storage link exists
php artisan storage:link || true

# Cache configurations in production
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Run database migrations if DB is configured
if [ -n "$DB_HOST" ] && [ "$DB_HOST" != "127.0.0.1" ]; then
    echo "Running database migrations..."
    php artisan migrate --force || echo "Migration skipped or failed"
fi

exec "$@"
