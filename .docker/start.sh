#!/bin/bash
set -e

# Update Apache port dynamically from PORT env var (Vercel sets this).
# Dockerfile.vercel already rewrote ports.conf to "Listen ${PORT:-80}" at
# build time, so looking for the literal "Listen 80" here matched nothing and
# Apache was handed an unresolved shell expression, which it read as an empty
# port: AH00526, "Port must be specified". Both spellings are substituted so
# this works whether or not that build step has run.
PORT=${PORT:-80}
sed -i -e "s/Listen \${PORT:-80}/Listen $PORT/" -e "s/^Listen 80$/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/\${PORT:-80}/$PORT/g" /etc/apache2/sites-available/000-default.conf

# Apache reads no value as no port at all, so fail here with the reason rather
# than letting apache2-foreground exit with a bare code 1.
if ! grep -qE "^[[:space:]]*Listen[[:space:]]+[0-9]+" /etc/apache2/ports.conf; then
    echo "start.sh: no valid Listen directive in /etc/apache2/ports.conf" >&2
    grep -n 'Listen' /etc/apache2/ports.conf >&2 || true
    exit 1
fi

# PHP fatal errors go to Apache's error log, which is a file inside the
# container and is never shown by the platform. A fatal before Laravel boots
# therefore shows up only as a bare "GET / 500" with an empty body, which is
# what happened here. Sending PHP's own errors to stderr makes them visible.
printf 'error_log = /dev/stderr\nlog_errors = 1\ndisplay_errors = Off\n' \
    > /usr/local/etc/php/conf.d/zz-container-logging.ini

# database/database.sqlite is excluded from the build context, so when no
# database is configured SQLite is the fallback connection and it will not
# create its own file. Laravel's own scaffolding does the same touch before
# migrating, and composer.json's post-create-project script is where this
# project already does it.
[ -f database/database.sqlite ] || touch database/database.sqlite

# Running the migration must not take the site down when it fails. Sessions and
# cache default to file precisely so the public pages keep serving without a
# database; only auth and the collaboration form ask for one. So a failure here
# is reported to stderr and startup continues.
if ! php artisan migrate --force; then
    echo "start.sh: migrate gagal, halaman publik tetap dilayani" >&2
fi

# Clear and cache Laravel config for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Apache in foreground
apache2-foreground
