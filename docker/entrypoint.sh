#!/bin/bash
set -e

# For development: try to run migrations (will fail gracefully if no DB)
if [ "$DB_CONNECTION" = "mysql" ]; then
    php artisan migrate --force 2>/dev/null || true
fi

exec "$@"
