# Ecom Workspace

This folder contains a starter ecommerce system split into 3 separate applications:

- `frontend`: the customer website
- `backend`: the Laravel API and business logic
- `dashboard`: the admin panel

This README is the main guide for the full workspace. If you are new, read this file first.

## 1. What This Project Is

This is a single-vendor ecommerce project.

That means:

- only the admin side manages products
- customers browse and buy products online
- the backend stores data and exposes APIs
- the frontend is for customers
- the dashboard is for staff

The current workspace already includes starter code for:

- authentication
- product catalog
- categories and brands
- cart
- wishlist
- checkout
- admin pages
- order pages

## 2. Tech Stack

### Frontend

- Next.js
- React
- TypeScript
- Tailwind CSS

### Dashboard

- Next.js
- React
- TypeScript
- Tailwind CSS

### Backend

- Laravel 13
- PHP 8.5
- Laravel Sanctum
- MySQL

## 3. Important Note About phpMyAdmin

You said you are using the web version of phpMyAdmin.

That is fine, but remember:

- phpMyAdmin is not the database
- phpMyAdmin is only a tool to manage MySQL
- Laravel must connect to the actual MySQL server

So in `backend/.env`, you must use the real database connection details from your hosting provider.

Correct example:

```env
DB_CONNECTION=mysql
DB_HOST=your-real-mysql-host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
DB_SOCKET=
```

Do not use the phpMyAdmin website URL as `DB_HOST`.

## 4. Workspace Structure

```text
ecom/
├── README.md
├── .nvmrc
├── frontend/
├── backend/
└── dashboard/
```

### `frontend`

Customer-facing website.

### `backend`

Laravel API, authentication, data models, and business rules.

### `dashboard`

Admin interface for products, categories, content, and orders.

## 5. Read These READMEs Too

Each application has its own detailed README:

- `frontend/README.md`
- `backend/README.md`
- `dashboard/README.md`

There is also a `docs/` folder for deeper technical notes:

- `docs/README.md`
- `docs/API_REFERENCE.md`
- `docs/DATABASE_OVERVIEW.md`
- `docs/PROJECT_FLOW.md`
- `docs/DOCKER_SETUP.md`

Use this file for the big picture, then open the app-specific README when working inside one app.

## 6. Requirements Before Running

You should have these installed:

- Node.js `22.x`
- npm
- PHP
- Composer
- access to a MySQL database

This project includes `.nvmrc`, so if you use `nvm`, run:

```bash
nvm use
```

## 7. Recommended Port Setup

Use these ports during development:

- frontend: `3000`
- dashboard: `3001`
- backend: `8000`

Why this matters:

- frontend and dashboard should not fight over the same port
- Sanctum and local browser-based API work are easier when ports are clear

## 8. Step-By-Step Setup For Beginners

Follow this exact order.

### Step 1: Configure backend database access

Open:

- `backend/.env`

Fill in these values using the real MySQL values from your hosting panel or server:

```env
APP_URL=http://localhost
FRONTEND_URL=http://localhost:3000
DASHBOARD_URL=http://localhost:3001

DB_CONNECTION=mysql
DB_HOST=your_mysql_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
DB_SOCKET=

SANCTUM_STATEFUL_DOMAINS=localhost:3000,localhost:3001,127.0.0.1:3000,127.0.0.1:3001
```

### Step 2: Start backend setup

```bash
cd backend
composer install
php artisan migrate --seed
php artisan serve
```

Backend will usually run at:

```text
http://127.0.0.1:8000
```

### Step 3: Start frontend

Open a new terminal:

```bash
cd frontend
npm install
npm run dev
```

Frontend will usually run at:

```text
http://localhost:3000
```

### Step 4: Start dashboard

Open another terminal:

```bash
cd dashboard
npm install
npm run dev -- --port 3001
```

Dashboard will usually run at:

```text
http://localhost:3001
```

## 9. Seeded Development Accounts

When you run:

```bash
php artisan migrate --seed
```

the backend creates sample users.

Current sample emails:

- `admin@ecom.test`
- `manager@ecom.test`
- `support@ecom.test`
- `customer@ecom.test`

Default password:

```text
password
```

Only use this for development.

## 10. Current Feature Coverage

### Backend currently includes

- auth routes
- product catalog routes
- category routes
- cart routes
- wishlist routes
- checkout route
- roles
- seeders
- Sanctum setup

### Frontend currently includes

- home page
- products page
- product detail page
- category page
- login page
- cart page
- wishlist page
- checkout page

### Dashboard currently includes

- overview page
- products page
- categories page
- content page
- orders page
- login page

## 11. Current API Summary

### Auth

- `POST /api/auth/register`
- `POST /api/auth/login`
- `GET /api/auth/me`
- `POST /api/auth/logout`

### Catalog

- `GET /api/catalog/categories`
- `GET /api/catalog/products`
- `GET /api/catalog/products/{slug}`

### Cart

- `GET /api/cart`
- `POST /api/cart/items`
- `PATCH /api/cart/items/{item}`
- `DELETE /api/cart/items/{item}`

### Wishlist

- `GET /api/wishlist`
- `POST /api/wishlist/items`
- `DELETE /api/wishlist/items/{item}`

### Checkout

- `POST /api/checkout`

## 12. Common Problems And Fixes

### Problem: `php artisan migrate --seed` fails

Check:

- database host is correct
- database name exists
- username and password are correct
- MySQL user has permission to connect and create tables

### Problem: frontend does not start

Run:

```bash
npm install
npm run dev
```

### Problem: dashboard tries to use port 3000

Run it on 3001:

```bash
npm run dev -- --port 3001
```

### Problem: you only know the phpMyAdmin URL

That is not enough for Laravel.

You still need:

- DB host
- DB port
- DB name
- DB user
- DB password

## 13. What To Build Next

Recommended next steps:

- connect frontend pages to real backend APIs
- connect dashboard pages to real backend APIs
- add role-based authorization in backend
- add payment gateway logic
- add invoice generation
- add email notifications
- add abandoned cart automation

## 14. Docker Setup

This workspace now includes Docker support for all 3 apps plus MySQL and phpMyAdmin.

Main file:

- `docker-compose.yml`

Docker services included:

- `frontend`
- `dashboard`
- `backend`
- `mysql`
- `phpmyadmin`

To start everything with Docker:

```bash
docker compose up --build
```

Main Docker URLs:

- frontend: `http://localhost:3000`
- dashboard: `http://localhost:3001`
- backend: `http://localhost:8000`
- phpMyAdmin: `http://localhost:8080`

Read full Docker instructions in:

- `docs/DOCKER_SETUP.md`

## 15. App-Specific Documentation

Read these next:

- `frontend/README.md`
- `backend/README.md`
- `dashboard/README.md`

Also read:

- `docs/README.md`