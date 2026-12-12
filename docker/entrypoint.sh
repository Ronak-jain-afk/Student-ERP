#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"

cat > /etc/apache2/ports.conf <<EOF
Listen ${PORT}
EOF

cat > /etc/apache2/sites-available/000-default.conf <<EOF
<VirtualHost *:${PORT}>
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog \${APACHE_LOG_DIR}/error.log
    CustomLog \${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY environment variable is not set." >&2
    exit 1
fi

php artisan package:discover --ansi --no-interaction
php artisan migrate --seed --force --no-interaction
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
