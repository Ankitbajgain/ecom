# Backend README

This app is the Laravel backend for the ecommerce project.

It handles:

- authentication
- product catalog APIs
- category APIs
- cart APIs
- wishlist APIs
- checkout APIs
- order data
- user roles

## 1. Backend Stack

- Laravel 13
- PHP 8.5
- Laravel Sanctum
- MySQL

## 2. Very Important For phpMyAdmin Users

If you use phpMyAdmin in a web browser, remember:

- phpMyAdmin is only a tool
- MySQL is the real database
- Laravel must connect to the real MySQL server

So your `.env` file needs the actual MySQL credentials from your hosting panel.

Correct example:

```env
DB_CONNECTION=mysql
DB_HOST=your_real_mysql_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
DB_SOCKET=
```

Do not put the phpMyAdmin site URL into `DB_HOST`.

## 3. Backend Structure

```text
backend/
├── app/
│   ├── Actions/
│   ├── Enums/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Models/
│   ├── Repositories/
│   ├── Services/
│   └── Support/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── routes/
└── README.md
```

## 4. Important Folders Explained

### `app/Models`

Current important models:

- `User`
- `Brand`
- `Category`
- `Product`
- `ProductVariant`
- `Cart`
- `CartItem`
- `Wishlist`
- `WishlistItem`
- `CustomerAddress`
- `Order`
- `OrderItem`

### `app/Http/Controllers/Api`

Current API controllers:

- `AuthController`
- `CatalogCategoryController`
- `CatalogProductController`
- `CartController`
- `WishlistController`
- `CheckoutController`

### `app/Http/Requests/Api`

Validation files for API requests.

### `app/Http/Resources`

These shape API responses.

### `database/migrations`

These create database tables.

### `database/seeders`

These insert sample data for development.

## 5. Setup Step By Step

### Step 1: Open backend folder

```bash
cd backend
```

### Step 2: Install PHP dependencies

```bash
composer install
```

### Step 3: Configure `.env`

Update this file:

- `backend/.env`

Check these values:

```env
APP_NAME="Ecom Backend"
APP_URL=http://localhost
FRONTEND_URL=http://localhost:3000
DASHBOARD_URL=http://localhost:3001

DB_CONNECTION=mysql
DB_HOST=your_mysql_host
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
DB_SOCKET=

SANCTUM_STATEFUL_DOMAINS=localhost:3000,localhost:3001,127.0.0.1:3000,127.0.0.1:3001
```

### Step 4: Create database tables and sample data

```bash
php artisan migrate --seed
```

### Step 5: Start Laravel server

```bash
php artisan serve
```

Default backend URL:

```text
http://127.0.0.1:8000
```

## 6. Seeded Accounts

After seeding, these users exist:

- `admin@ecom.test`
- `manager@ecom.test`
- `support@ecom.test`
- `customer@ecom.test`

Password:

```text
password
```

## 7. Current API Routes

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

## 8. Example Payloads

### Register

```json
{
	"name": "John Doe",
	"email": "john@example.com",
	"password": "password123",
	"password_confirmation": "password123",
	"phone": "+1 555 0100",
	"device_name": "frontend-browser"
}
```

### Login

```json
{
	"email": "customer@ecom.test",
	"password": "password",
	"device_name": "frontend-browser"
}
```

### Add Cart Item

```json
{
	"product_id": 1,
	"product_variant_id": 1,
	"quantity": 2
}
```

### Add Wishlist Item

```json
{
	"product_id": 2
}
```

### Checkout

```json
{
	"shipping_address": {
		"label": "Home",
		"full_name": "John Doe",
		"phone": "+1 555 0100",
		"line_1": "221 Market Street",
		"line_2": "Apt 8B",
		"city": "San Francisco",
		"state": "California",
		"postal_code": "94105",
		"country_code": "US"
	},
	"save_address": true,
	"notes": "Leave package at the reception desk"
}
```

## 9. Current Database Coverage

This backend currently contains schema for:

- users
- personal access tokens
- brands
- categories
- products
- product variants
- customer addresses
- carts
- cart items
- wishlists
- wishlist items
- orders
- order items
- sessions
- cache
- jobs

## 10. Useful Commands

Show routes:

```bash
php artisan route:list
```

Run migrations:

```bash
php artisan migrate
```

Run seeders:

```bash
php artisan db:seed
```

Reset and reseed everything:

```bash
php artisan migrate:fresh --seed
```

## 11. Troubleshooting

### If migration fails

Check:

- MySQL host is correct
- database exists
- username/password are correct
- MySQL user has table permissions

### If route list fails

Try:

```bash
composer install
php artisan config:clear
php artisan route:list
```

### If auth fails later in browser-based requests

Check:

- `SANCTUM_STATEFUL_DOMAINS`
- frontend and dashboard ports
- backend URL configuration

## 12. Good Next Steps For This App

- role-based authorization middleware
- product CRUD endpoints
- category CRUD endpoints
- order status update endpoints
- payment integration service classes
- email notifications
- invoice generation

## 13. Related READMEs

Read these too:

- `../README.md`
- `../frontend/README.md`
- `../dashboard/README.md`

For Docker usage, also read:

- `../docs/DOCKER_SETUP.md`
- `../docs/DATABASE_OVERVIEW.md`
- `../docs/API_REFERENCE.md`
