# Laravel 10 Organic E-Commerce — Admin Panel + Dynamic Banners (v2)

## What's New in v2
- Dynamic **Home Page Banners** module (`banners` table, `Banner` model, `Admin\BannerController`, CRUD views + image upload + 4 background themes + sort order + active toggle).
- Frontend `HomeController` & `home.blade.php` automatically display active banners from the database.
- Combined `database/admin_and_banners.sql` with `is_admin` column, default Admin user `INSERT` query, `banners` table schema, and 5 sample banners.

## Setup Steps
1. Extract this ZIP into your Laravel 10 project root (replaces/merges `app`, `database`, `public`, `resources`, `routes`).
2. Import `database/admin_and_banners.sql` in phpMyAdmin (if `is_admin` column already exists, run only steps 2, 3, and 4 from that SQL file).
3. Ensure `app/Http/Kernel.php` has `'admin' => \App\Http\Middleware\AdminMiddleware::class,` inside `$middlewareAliases`.
4. Login at `http://127.0.0.1:8000/admin/login`:
   - **Email:** `admin@example.com`
   - **Password:** `password`
