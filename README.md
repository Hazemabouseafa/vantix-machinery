# VANTIX Machinery â€” WordPress Project

Custom WordPress theme, installable theme package, static preview, and local SQLite-backed WordPress workspace for **VANTIX Machinery**.

## Repository Structure

- `outputs/vantix-machinery/` â€” Original standalone VANTIX Machinery WordPress theme source (`front-page.php`, `header.php`, `footer.php`, `functions.php`, `index.php`, `style.css`, `README.md`, `assets/plant-line.svg`, `assets/fonts/manrope-latin.woff2`, `assets/fonts/OFL.txt`, `assets/js/motion.js`).
- `outputs/vantix-machinery.zip` â€” Ready-to-upload WordPress theme package.
- `work/vantix-wp/` â€” Local WordPress core installation and `wp-content/` (including the `vantix-machinery` theme with `assets/images/pharma-filling-line.jpg`, `wp-content/db.php` drop-in, and `wp-content/plugins/sqlite-database-integration/`).
- `work/vantix-wp/wp-config.example.php` â€” Secret-free WordPress + SQLite configuration template.
- `work/vantix-wp-data/` â€” Directory for the local SQLite database file (`vantix.sqlite` is ignored by Git; `.htaccess` and `index.php` protect directory access).
- `work/vantix-preview/` â€” Static HTML/CSS/SVG/JS preview (`work/make-vantix-preview.ps1` builds `index.html` from the theme templates).
- `work/sqlite-plugin/` â€” Extracted copy of the WordPress SQLite Database Integration plugin.
- `work/download-local-assets.js` â€” Helper script to download upstream WordPress/plugin/reference archives into `work/downloads/` (ignored by Git).
- `Dockerfile`, `nixpacks.toml`, `nginx.template.conf`, `composer.json`, `deploy/` â€” Container and Coolify deployment setup (Apache/PHP 8.3 and Nixpacks PHP-FPM/Nginx) with automatic secret-free WordPress + SQLite runtime bootstrap.

## Deploying on Coolify

The repository is pre-configured to deploy **VANTIX Machinery (WordPress)** cleanly from the repository root (`/`) using either **Dockerfile** (recommended) or **Nixpacks** â€” **do not** use the `Static` build pack for WordPress.

### Recommended Settings in Coolify

- **Build Pack:** `Dockerfile` (recommended) or `Nixpacks`
- **Base Directory:** `/`
- **Ports Exposes:** `80` (for `Dockerfile`; Nixpacks binds `${PORT}` automatically)
- If you previously deployed an earlier commit and Coolify says `Build step skipped`, click **Redeploy** (or **Redeploy without cache** after changing Build Pack settings).

### What Happens Automatically at Runtime

- `deploy/wp-config.container.php` provides a secret-free container configuration:
  - Generates unique WordPress cryptographic salts on first boot inside `vantix-wp-data/.wp-salts.php` (outside Git).
  - Handles Coolify reverse-proxy `X-Forwarded-Proto: https` and `Host` headers dynamically (or uses `WP_HOME` / `WP_SITEURL` if set).
  - Sets `WP_DEFAULT_THEME` to `vantix-machinery` and runs SQLite by default (`work/vantix-wp-data/vantix.sqlite`).
- `deploy/bootstrap-wp.php` initializes the SQLite WordPress database on first boot if empty, activates `vantix-machinery` and `sqlite-database-integration/load.php`, and generates a random runtime admin password unless `WP_ADMIN_PASSWORD` is provided.

### Optional Environment Variables & Persistent Storage

- **Persistent Storage (for `Dockerfile`):** Mount volumes at `/var/www/vantix-wp-data` (SQLite database & runtime salts) and `/var/www/html/wp-content/uploads` (media uploads) so data survives redeploys.
- **Dashboard Login Variables (`/wp-admin`):** Set `WP_ADMIN_USER`, `WP_ADMIN_EMAIL`, and `WP_ADMIN_PASSWORD` in Coolify Environment Variables and redeploy. Even on an existing database volume, setting `WP_ADMIN_PASSWORD` creates or updates that administrator account at startup so you can sign in immediately at `/wp-admin/`.
- **Optional URL & Database Variables:** `WP_HOME`, `WP_SITEURL`, or `DB_ENGINE=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASSWORD` for external MySQL/MariaDB.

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

## Included Credentials and Database (owner decision)

At the owner's request this repository includes the full local WordPress state so `/wp-admin` works after deployment:

- `work/vantix-wp/wp-config.php` (local config; the Docker/Nixpacks builds replace it with the portable `deploy/wp-config.container.php`)
- `work/vantix-wp-data/vantix.sqlite` (the local SQLite database with the admin account)
- `work/vantix-admin-local.txt` (local admin username/password)

> **Warning:** if this repository is public, these credentials are public. Change the admin password after first login, or make the repository private.

Still excluded (`.gitignore`): logs, temporary files, runtime-generated salts/locks, and `work/downloads/` (reproducible with `node work/download-local-assets.js`).
