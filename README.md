# VANTIX MACHINERY — Bilingual WordPress + Coolify Deployment

Custom bilingual (`EN` / `العربية` RTL) WordPress website for **VANTIX MACHINERY** built with a custom theme (`vantix-machinery`), self-hosted `Barlow` / `Lato` / `Cairo` fonts, GSAP 3.13 + ScrollTrigger + SplitText, Polylang, and full admin editability.

## Deploy on Coolify (Recommended: `Dockerfile` Build Pack)
1. Connect repository **`Hazemabouseafa/vantix-machinery`** (branch **`main`**) in Coolify.
2. Select **Build Pack: `Dockerfile`** and set **Port Exposes: `80`**.
3. *(Recommended for keeping client edits across redeploys)* Add two Persistent Storage volumes in Coolify:
   - `/var/www/html/wp-content/database` (persists SQLite database & runtime salts)
   - `/var/www/html/wp-content/uploads` (persists uploaded images, PDFs & videos)
   *(Even with empty volumes on first deploy, `deploy/wp-entrypoint.sh` automatically hydrates them from the built-in seed data.)*
4. Click **Deploy** — the site and `/wp-admin/` come up live immediately with zero extra database configuration.

## WordPress Admin Credentials
- **Login URL**: `https://your-domain.com/wp-admin/`
- **Username**: `vantix_admin`
- **Password**: `Vantix@2026!#`

*(Optional external MySQL/MariaDB mode: import `vantix-database.sql` and set `DB_ENGINE=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` in Coolify environment variables.)*
