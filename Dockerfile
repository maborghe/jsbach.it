FROM wordpress:php8.3-apache

# WP-CLI, used by the entrypoint to install and configure the site on first boot
RUN curl -fsSL -o /usr/local/bin/wp \
      https://github.com/wp-cli/wp-cli/releases/download/v2.12.0/wp-cli-2.12.0.phar \
    && chmod +x /usr/local/bin/wp \
    && wp --allow-root --info >/dev/null

COPY docker/apache/jsbach.conf /etc/apache2/conf-enabled/jsbach.conf
COPY docker/entrypoint.sh /usr/local/bin/jsbach-entrypoint.sh
COPY docker/seed-pages.php /usr/local/share/jsbach/seed-pages.php
RUN chmod +x /usr/local/bin/jsbach-entrypoint.sh

# The theme, the custom plugins and the uploads are NOT in the image: docker-compose.yml
# bind-mounts them from ./src. Twenty Twenty-Five (parent theme) ships with the base image.
ENTRYPOINT ["jsbach-entrypoint.sh"]
CMD ["apache2-foreground"]
