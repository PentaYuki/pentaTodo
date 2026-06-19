#!/bin/sh

# Copy .env if not exists
if [ ! -f ".env" ]; then
    echo "Creating .env file from .env.example..."
    cp .env.example .env
fi

# Install dependencies if vendor folder is missing (usually in production/deployment)
if [ ! -d "vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --no-interaction --optimize-autoloader
fi

# Generate key if not set
if ! grep -q "APP_KEY=base64" .env || [ -z "$(grep APP_KEY .env | cut -d '=' -f2)" ]; then
    echo "Generating application key..."
    php artisan key:generate --force
fi

# Determine database connection type
DB_CONN="$DB_CONNECTION"
if [ -z "$DB_CONN" ]; then
    DB_CONN=$(grep DB_CONNECTION .env | cut -d '=' -f2 | tr -d '\r' | tr -d ' ' 2>/dev/null)
fi
if [ -z "$DB_CONN" ]; then
    DB_CONN="sqlite"
fi

if [ "$DB_CONN" = "mysql" ]; then
    echo "Waiting for MySQL database connection..."
    until php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0); } catch (Exception \$e) { exit(1); }" > /dev/null 2>&1; do
        echo "Database not ready, sleeping..."
        sleep 3
    done
    echo "MySQL Database connection is ready!"
elif [ "$DB_CONN" = "sqlite" ]; then
    echo "Using SQLite database, ensuring database file exists..."
    mkdir -p database
    touch database/database.sqlite
else
    echo "Using non-MySQL database ($DB_CONN), skipping MySQL wait check."
fi

echo "Database is ready! Running migrations..."
php artisan migrate --force

echo "Starting PHP-FPM..."
exec php-fpm
