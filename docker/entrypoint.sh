#!/bin/bash
set -euo pipefail

# 1. Let the official entrypoint copy WordPress core and generate wp-config.php.
#    "apache2 -v" matches its apache2* branch, runs the setup, prints the version and exits.
docker-entrypoint.sh apache2 -v >/dev/null

WP="runuser -u www-data -- wp --path=/var/www/html"

# 2. Wait for MySQL
until php -r 'exit(@mysqli_connect(getenv("WORDPRESS_DB_HOST"), getenv("WORDPRESS_DB_USER"), getenv("WORDPRESS_DB_PASSWORD"), getenv("WORDPRESS_DB_NAME")) ? 0 : 1);'; do
  echo "Waiting for the database..."; sleep 2
done

# Uploads is a bind mount owned by the host user; WordPress must be able to write to it
chown -R www-data:www-data /var/www/html/wp-content/uploads

# 3. First boot: install WordPress on the empty database
if ! $WP core is-installed 2>/dev/null; then
  : "${SITE_URL:?SITE_URL is required}" "${WP_ADMIN_PASSWORD:?WP_ADMIN_PASSWORD is required}"
  $WP core install --url="$SITE_URL" --title="${SITE_TITLE:-JSBach.it}" \
      --admin_user="${WP_ADMIN_USER:-admin}" --admin_password="$WP_ADMIN_PASSWORD" \
      --admin_email="${WP_ADMIN_EMAIL:-admin@example.com}" --skip-email
  $WP rewrite structure '/%postname%/'
  $WP theme activate jsbach
  # jsbach_it's activation hook creates the pages and tables and imports Libri/Concerti CSVs
  $WP plugin activate jsbach_it parole table-libri
  $WP eval-file /usr/local/share/jsbach/seed-pages.php
  $WP post delete 2 --force 2>/dev/null || true   # default sample page
  $WP rewrite flush
  # remove WordPress's sample content that the original site does not have
  $WP post delete $($WP post list --post_type=post --format=ids) --force 2>/dev/null || true
fi

exec "$@"
