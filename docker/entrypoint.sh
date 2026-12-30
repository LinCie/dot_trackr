#!/bin/sh
set -e

cd /var/www/html

# Ensure writable storage and cache directories
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

# Cache configuration, routes, and views in production
if [ "${APP_ENV}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

# Wait until MySQL is accepting TCP connections for the configured database
wait_for_db() {
    if [ "${DB_CONNECTION:-}" != "mysql" ]; then
        return 0
    fi

    echo "Waiting for MySQL at ${DB_HOST:-mysql}:${DB_PORT:-3306}..."
    max_attempts="${DB_WAIT_ATTEMPTS:-60}"
    attempt=1

    while [ "$attempt" -le "$max_attempts" ]; do
        if php -r '
            $dsn = sprintf(
                "mysql:host=%s;port=%s;dbname=%s",
                getenv("DB_HOST") ?: "mysql",
                getenv("DB_PORT") ?: "3306",
                getenv("DB_DATABASE") ?: "trackr"
            );
            try {
                new PDO($dsn, getenv("DB_USERNAME") ?: "trackr", getenv("DB_PASSWORD") ?: "", [
                    PDO::ATTR_TIMEOUT => 2,
                ]);
                exit(0);
            } catch (Throwable $e) {
                exit(1);
            }
        ' >/dev/null 2>&1; then
            echo "MySQL is ready."
            return 0
        fi

        attempt=$((attempt + 1))
        sleep 2
    done

    echo "MySQL did not become ready in time." >&2
    exit 1
}

# Run pending migrations and optional seeding when enabled
if [ "${RUN_MIGRATIONS:-false}" = "true" ] || [ "${RUN_SEED:-false}" = "true" ]; then
    wait_for_db
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEED:-false}" = "true" ]; then
    php artisan db:seed --force
fi

exec "$@"
