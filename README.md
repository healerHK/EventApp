# EventApp

EventApp is a Laravel-based event management web application that demonstrates practical full-stack development: authentication, role-based workflows, event creation, public event discovery, booking flows and organizer/attendee interactions.

This is a compact portfolio project intended to show web application fundamentals beyond AI-only systems.

## Features

- User registration and login.
- Organizer and attendee workflows.
- Event CRUD pages and public event browsing.
- Event booking flow.
- Category/filter support.
- Server-rendered Laravel Blade UI with Vite-powered frontend assets.
- Feature tests for registration, guest access, attendee actions and organizer actions.

## Tech stack

- Backend: Laravel 9, PHP 8+
- Frontend: Blade, Vite, Tailwind CSS, JavaScript
- Database: SQLite for local development/testing
- Testing: PHPUnit / Laravel feature tests

## Local setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

For local SQLite development:

```bash
touch database/database.sqlite
```

Update `.env`:

```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database/database.sqlite
```

Run migrations and seeders:

```bash
php artisan migrate --seed
```

Start the app:

```bash
php artisan serve
npm run dev
```

## Build and test

```bash
npm run build
php artisan test
```

## Security / repository hygiene

The repository intentionally ignores local secrets and runtime state:

- `.env`
- SQLite databases
- Laravel logs
- framework sessions/cache/views
- `vendor/`
- `node_modules/`

Only source code, configuration templates and project documentation are intended to be committed.
