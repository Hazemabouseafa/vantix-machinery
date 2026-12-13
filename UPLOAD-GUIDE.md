# VANTIX MACHINERY WordPress — Deployment & Admin Guide

## 1. Admin Login Credentials
- **Admin URL**: `https://yourdomain.com/wp-admin/`
- **Username**: `vantix_admin`
- **Password**: `Vantix@2026!#`

*(Change the password after first login from **Users -> Profile**.)*

## 2. Two Ready-to-Upload Options

### Option A — Instant Upload (Zero MySQL Setup, Uses Built-in SQLite)
1. Upload the entire contents of this folder (`vantix-machinery`) to your hosting `public_html/` (PHP 8.1+ with `pdo_sqlite` enabled — standard on Hostinger, cPanel, Namecheap, etc.).
2. Open your domain in the browser — everything works immediately (all pages, products, PDFs, videos, English & Arabic `/ar/`).

### Option B — Standard cPanel MySQL Hosting (Recommended for Large Scale)
1. Create a MySQL database & user in cPanel / phpMyAdmin.
2. Import **`vantix-database.sql`** into that MySQL database via phpMyAdmin.
3. Delete `wp-content/db.php`.
4. Replace `wp-config.php` with `wp-config-mysql-template.php` (renamed to `wp-config.php`) and fill in `DB_NAME`, `DB_USER`, and `DB_PASSWORD`.
5. Upload all files to `public_html/`. Notice `WP_HOME` and `WP_SITEURL` adapt automatically to your domain!

## 3. How the Client Edits Everything in `/wp-admin/`
- **Logo, Colors, Phone, Email, Address, Social Links, Topbar & Footer**: Go to **VANTIX Settings** in the left WordPress menu.
- **Home / About / Products / Services / Spare Parts / Contact Page Copy & Images**: Open **Pages**, click any English or Arabic page, and edit the **VANTIX Page Content & Visuals** fields right under the editor.
- **Machines, Specs & PDF Brochures**: Go to **Products & Machinery** (`vantix_product`). Edit specifications (`Parameter | Value`), upload PDFs/certificates, or assign categories & suppliers.
- **Services, Spare Parts & EVA Pharma Videos**: Manage directly from **Services**, **Spare Parts**, and **Client Installations & Videos** in the sidebar.
- **Quote Requests & Newsletter**: Every contact/quote submission is saved in **Quote Requests** and emailed to your configured email; newsletter emails are stored in **Newsletter Subscribers**.
