# Dashboard Test App

Laravel 13 + Inertia.js + Vue 3 application for managing:

- Clients
- Products
- Stock quantities

## Requirements

- PHP `8.3+`
- Composer
- Node.js `18+`
- npm

## Clone The Project

```bash
git clone <your-repository-url>
cd dashboard-test
```

## Install

1. Install PHP dependencies

```bash
composer install
```

2. Install frontend dependencies

```bash
npm install
```

3. Create the environment file

```bash
cp .env.example .env
```

If you are on Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

4. Generate the application key

```bash
php artisan key:generate
```

## Database Setup

This project is configured to use `sqlite` by default.

1. Create the SQLite database file if it does not exist:

```bash
touch database/database.sqlite
```

If you are on Windows PowerShell:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

2. Run migrations:

```bash
php artisan migrate
```

## Run The App

Start the backend server:

```bash
php artisan serve
```

Start the frontend dev server in another terminal:

```bash
npm run dev
```

Open:

```text
http://127.0.0.1:8000
```

## One Command Setup

You can also use the Composer setup script:

```bash
composer run setup
```

## Available Features

- Client CRUD
- Product CRUD
- Stock management with inline quantity update
- Vue pages using Inertia.js
- Atomic-style frontend structure

## Useful Commands

Run production build:

```bash
npm run build
```

Run tests:

```bash
composer test
```

Check PHP formatting:

```bash
composer run lint:check
```

Check frontend formatting:

```bash
npm run format:check
```

## Main Routes

- `/clients`
- `/products`
- `/stock-produits`

## Notes

- Product creation also creates a stock row automatically.
- Stock management updates only the quantity.
- Resource dates are normalized in API/resource responses.
