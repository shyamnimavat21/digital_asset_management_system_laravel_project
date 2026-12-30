# Digital Asset Management System (Laravel 10)

## Requirements
- PHP 8.1 or newer
- Composer
- MySQL (Laragon works)
- PHP extensions required by Laravel, including `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, and `bcmath`

## Run on Windows with Laragon

1. Extract this folder into `C:\laragon\www\digital_asset_management_system`.
2. Open Laragon and click **Start All** (Apache and MySQL).
3. Open `http://localhost/phpmyadmin`.
4. Create a database named **digital_asset_management_system**.
   - Select the `utf8mb4_unicode_ci` collation if phpMyAdmin asks.
   - Do not create tables manually; Laravel migrations create them.
5. Open Command Prompt / PowerShell in the project folder:
   ```bat
   cd C:\laragon\www\digital_asset_management_system
   ```
6. Check that `.env` has these database settings (change username/password if yours differ):
   ```env
   APP_NAME="Digital Asset Management"
   APP_ENV=local
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=digital_asset_management_system
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Install PHP packages if the `vendor` folder is missing:
   ```bat
   composer install
   ```
8. Generate an app key only if `APP_KEY` is empty:
   ```bat
   php artisan key:generate
   ```
9. Create the database tables:
   ```bat
   php artisan migrate
   ```
   Type `yes` if Laravel asks for confirmation.
10. Enable public access to uploaded files:
    ```bat
    php artisan storage:link
    ```
11. Clear cached configuration and start the development server:
    ```bat
    php artisan optimize:clear
    php artisan serve
    ```
12. Open **http://127.0.0.1:8000** in your browser.

## If file uploads above 2 MB fail
In the PHP configuration used by Laragon, set:
```ini
upload_max_filesize = 50M
post_max_size = 55M
```
Restart Apache / Laragon after changing `php.ini`. The application currently validates uploaded files up to 50 MB.

## Database structure
The `assets` table is created by:
`database/migrations/2026_01_01_000001_create_assets_table.php`

Columns:
- `id` – primary key
- `title` – asset title
- `category` – category (Images, Documents, Videos, Branding, Archives)
- `description` – optional description
- `file_path` – stored file path
- `original_name` – original uploaded filename
- `file_type` – MIME type
- `file_size` – file size in bytes
- `created_at`, `updated_at` – timestamps

Uploaded files are stored in `storage/app/public/assets`; the `public/storage` link makes them accessible in the browser.

## Main features
- Create/upload assets
- List and display assets
- Search by title, category, or original filename
- View/download an asset
- Edit asset details and optionally replace its file
- Delete the asset and its stored file

## Useful commands
```bat
php artisan route:list
php artisan migrate:status
php artisan migrate:rollback
php artisan optimize:clear
```

If MySQL reports `Access denied`, correct `DB_USERNAME` and `DB_PASSWORD` in `.env`.
If Laravel says the database does not exist, create `digital_asset_management_system` in phpMyAdmin first.
If uploaded files return 404, run `php artisan storage:link` and confirm `public/storage` exists.
