# URL Shortener (Laravel)

## Requirements

- PHP 8.1+
- Composer
- SQLite (recommended) or MySQL

## Setup (SQLite Recommended)

### 1) Clone & Install

git clone <REPO_URL>
cd <PROJECT_FOLDER>
composer install
cp .env.example .env
php artisan key:generate

### 2) Create SQLite DB file

touch database/database.sqlite

### 3) Update `.env` (important)

DB_CONNECTION=sqlite
DB_DATABASE=/ABSOLUTE/PATH/TO/PROJECT/database/database.sqlite

Get absolute path:
pwd

### 4) Migrate + Seed

php artisan migrate:fresh --seed

### 5) Run the app

php artisan serve
Open: http://127.0.0.1:8000

## Run Tests

php artisan test

## Seeded Users (Password: Password@123)

SuperAdmin (created using RAW SQL):

- superadmin@example.com

Company A:

- adminA@example.com (Admin)
- salesA@example.com (Sales)
- managerA@example.com (Manager)
- memberA@example.com (Member)

Company B:

- adminB@example.com (Admin)
- salesB@example.com (Sales)
- managerB@example.com (Manager)
- memberB@example.com (Member)

## Manual Testing (Quick)

- SuperAdmin: can login/logout, cannot create short URLs, cannot view global short URL list.
- Admin: cannot create short URLs, list excludes URLs from their own company.
- Member: cannot create short URLs, list excludes URLs created by themselves.
- Sales/Manager: can create short URLs.
- Guest cannot resolve /r/{code} (no redirect). Logged-in user can resolve and redirect.

Troubleshooting:
php artisan optimize:clear
