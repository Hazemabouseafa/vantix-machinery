# VANTIX Machinery — WordPress Project

Custom WordPress theme, installable theme package, static preview, and local SQLite-backed WordPress workspace for **VANTIX Machinery**.

## Repository Structure

- `outputs/vantix-machinery/` — Original standalone VANTIX Machinery WordPress theme source (`front-page.php`, `header.php`, `footer.php`, `functions.php`, `index.php`, `style.css`, `README.md`, `assets/plant-line.svg`, `assets/fonts/manrope-latin.woff2`, `assets/fonts/OFL.txt`, `assets/js/motion.js`).
- `outputs/vantix-machinery.zip` — Ready-to-upload WordPress theme package.
- `work/vantix-wp/` — Local WordPress core installation and `wp-content/` (including the `vantix-machinery` theme with `assets/images/pharma-filling-line.jpg`, `wp-content/db.php` drop-in, and `wp-content/plugins/sqlite-database-integration/`).
- `work/vantix-wp/wp-config.example.php` — Secret-free WordPress + SQLite configuration template.
- `work/vantix-wp-data/` — Directory for the local SQLite database file (`vantix.sqlite` is ignored by Git; `.htaccess` and `index.php` protect directory access).
- `work/vantix-preview/` — Static HTML/CSS/SVG/JS preview (`work/make-vantix-preview.ps1` builds `index.html` from the theme templates).
- `work/sqlite-plugin/` — Extracted copy of the WordPress SQLite Database Integration plugin.
- `work/download-local-assets.js` — Helper script to download upstream WordPress/plugin/reference archives into `work/downloads/` (ignored by Git).

## Local WordPress Setup (SQLite)

### Prerequisites

- **PHP 8.0+** (tested locally with PHP 8.3) with `pdo_sqlite` and `sqlite3` extensions enabled.
- Optional: **Node.js** (to run `work/download-local-assets.js`) and **PowerShell** (to run `work/make-vantix-preview.ps1`).

### Steps

1. **Create your local `wp-config.php` from the secret-free template:**

   ```powershell
   Copy-Item work/vantix-wp/wp-config.example.php work/vantix-wp/wp-config.php
   ```

   Or on macOS/Linux:

   ```bash
   cp work/vantix-wp/wp-config.example.php work/vantix-wp/wp-config.php
   ```

2. **Fill in unique salts and local values in `work/vantix-wp/wp-config.php`:**
   - Replace every `'put your unique phrase here'` with unique random strings (for example from `https://api.wordpress.org/secret-key/1.1/salt/`).
   - Keep `DB_ENGINE` set to `'sqlite'` and `DB_PATH` pointing to `dirname( __DIR__ ) . '/vantix-wp-data/vantix.sqlite'` (WordPress will create the database file inside `work/vantix-wp-data/` on first run).
   - Update `DB_USER` / `DB_PASSWORD` placeholders if switching to MySQL instead of SQLite (if switching to MySQL, also remove `work/vantix-wp/wp-content/db.php` and set `DB_ENGINE` accordingly or start from `wp-config-sample.php`).
   - Adjust `WP_HOME` and `WP_SITEURL` if you run the server on a different host or port.

3. **Start the local PHP development server:**

   ```bash
   php -S 127.0.0.1:8765 -t work/vantix-wp
   ```

4. **Finish WordPress initialization:**
   - Open `http://127.0.0.1:8765` in your browser and complete the WordPress first-time setup wizard (creates your local admin user in the local SQLite database).
   - In the WordPress admin dashboard, activate **VANTIX Machinery** under **Appearance -> Themes** (and ensure **SQLite Database Integration** is active under **Plugins** if needed).

## Installing the Theme on an Existing WordPress Site

1. Open **Appearance -> Themes -> Add New -> Upload Theme** in your WordPress admin dashboard.
2. Upload `outputs/vantix-machinery.zip` and click **Activate**.
3. For full theme notes (typography, GSAP/ScrollTrigger/Lenis motion, and copy customization), see [outputs/vantix-machinery/README.md](outputs/vantix-machinery/README.md).

## Static Preview

To regenerate `work/vantix-preview/index.html` from `outputs/vantix-machinery/`:

```powershell
pwsh -File work/make-vantix-preview.ps1
```

Then serve `work/vantix-preview/` with any static HTTP server (e.g. `php -S 127.0.0.1:8766 -t work/vantix-preview`).

## Excluded Files (`.gitignore`)

Secrets, credentials, local runtime databases, logs, caches, and downloaded upstream archives are intentionally excluded from Git, including:

- `work/vantix-wp/wp-config.php` and `.env*` files
- `work/vantix-admin-local.txt` and credential/key files (`*.pem`, `*.key`, etc.)
- `work/vantix-wp-data/*.sqlite*` (local SQLite runtime database containing local admin user records)
- `*.log`, `work/node-probe.txt`, `work/vantix-wp/wp-content/cache/`, `work/vantix-wp/wp-content/upgrade/`
- `work/downloads/` (upstream ZIP/JSON downloads reproducible with `node work/download-local-assets.js`)
