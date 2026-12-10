# jsbach.it deployment

Only the code lives here; WordPress core comes from the `wordpress:php8.3-apache` image and the database is created from scratch on first start.

- `src/themes/jsbach`, `src/plugins/*`, `src/uploads` are bind-mounted into the container (edit them on the host).
- `src/plugins/jsbach_it/data/{Libri,Concerti}.csv` are imported into SQL tables on first activation.
- `docker/entrypoint.sh` installs WordPress with WP-CLI, activates theme/plugins and `docker/seed-pages.php` creates the pages missing from the plugin hooks.

## Deploy
```
cp .env.example .env   # set SITE_URL, passwords
docker compose up -d --build
```
Admin: `${SITE_URL}/wp-admin`. To start over with an empty DB: `docker compose down -v`.
When a domain + HTTPS are in place, change `SITE_URL` and run
`docker compose exec wordpress wp --allow-root option update home <url>; ... siteurl <url>`.
`src/uploads` gets chown'd to www-data by the entrypoint.
