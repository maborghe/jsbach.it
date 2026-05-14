# jsbach_it Plugin — Build Instructions

## Prerequisites

- Node.js and npm installed
- Docker running (`docker compose up -d` from the repo root)
- WordPress available at http://localhost:8000

## Rebuild the plugin after editing block source files

Run the following from the plugin directory:

```bash
cd wordpress_data/wp-content/plugins/jsbach_it
npm run build
```

This compiles all block source files (including `src/side-heading/style.scss`) into `build/`.

WordPress loads assets directly from the `build/` directory, so **no WordPress cache flush or server restart is needed** — just reload http://localhost:8000 in your browser (hard-refresh with Ctrl+Shift+R if the old styles persist).

## Watch mode (rebuild on every save)

```bash
cd wordpress_data/wp-content/plugins/jsbach_it
npm start
```

Leave this running while you work; the build updates automatically on each file save.

## Directory layout

| Path | Purpose |
|------|---------|
| `src/<block-name>/` | Block source files (JS, SCSS, PHP) |
| `build/<block-name>/` | Compiled output (committed to git) |
| `jsbach_it.php` | Plugin entry point — registers blocks |

## Bibliografia import

The `jsbach_it` plugin owns the WordPress SQL table for `/bibliografia`.
Docker mounts the Wix export from `../Libri.csv` to `/var/www/Libri.csv`; on activation or first request the plugin imports it into the prefix-aware `jsbach_bibliografia` table and re-imports when the CSV hash changes.
