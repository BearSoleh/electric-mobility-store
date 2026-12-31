#!/bin/sh
set -eu

# A single Railway Free volume keeps both SQLite and private product images.
data=/var/www/html/storage/app
if [ -n "${RAILWAY_PROJECT_ID:-}" ] && [ "${RAILWAY_VOLUME_MOUNT_PATH:-}" != "$data" ]; then
    echo "Mount the staging volume at $data before deployment." >&2
    exit 1
fi
[ "$APP_ENV" = staging ] && [ "$DB_CONNECTION" = sqlite ] && [ "$DB_DATABASE" = "$data/staging.sqlite" ] || exit 1
chown www-data:www-data "$data"
if [ -z "${APP_KEY:-}" ]; then
    if [ ! -s "$data/.staging-key" ]; then
        (umask 077; php -r 'echo "base64:".base64_encode(random_bytes(32));' > "$data/.staging-key")
    fi
    APP_KEY=$(cat "$data/.staging-key")
    export APP_KEY
fi
export APP_URL="${APP_URL:-https://${RAILWAY_PUBLIC_DOMAIN:-localhost}}"
export APP_NAME="Electric Mobility Store — Academic Demo"

# Volumes are mounted at runtime, after Railway's pre-deploy phase.
su -s /bin/sh www-data -c '
    set -eu
    touch "$DB_DATABASE"
    php artisan package:discover --no-interaction
    php artisan migrate --force --no-interaction
    if [ ! -f storage/app/.catalog-seeded ]; then
        php artisan db:seed --class=DemoCatalogSeeder --force --no-interaction
        touch storage/app/.catalog-seeded
    fi
    if [ ! -f storage/app/.eforge-v1 ]; then
        php artisan db:seed --class=EforgeCatalogSeeder --force --no-interaction
        touch storage/app/.eforge-v1
    fi
    if [ ! -f storage/app/.canva-drafts-v1 ]; then
        php artisan db:seed --class=CanvaDraftSeeder --force --no-interaction
        touch storage/app/.canva-drafts-v1
    fi
    if [ ! -f storage/app/.x1-white-v1 ]; then
        php artisan db:seed --class=WhiteBackdropSeeder --force --no-interaction
        touch storage/app/.x1-white-v1
    fi
    php artisan config:cache
    php artisan view:cache
'

# PHP runs as an Apache module and needs prefork as the only active MPM.
for mpm in event worker; do
    for ext in load conf; do
        file="/etc/apache2/mods-enabled/mpm_$mpm.$ext"
        if [ -e "$file" ] || [ -L "$file" ]; then unlink "$file"; fi
    done
done
a2enmod mpm_prefork
printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf
sed -i "s/<VirtualHost .*>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf
apache2ctl configtest
exec apache2-foreground
