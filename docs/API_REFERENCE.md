# API Reference

This file lists the current backend API routes that exist in the Laravel app.

Base URL in local development:

```text
http://localhost:8000
```

## Authentication

### Register

- Method: `POST`
- Route: `/api/auth/register`

Example body:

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

- Method: `POST`
- Route: `/api/auth/login`

Example body:

```json
{
  "email": "customer@ecom.test",
  "password": "password",
  "device_name": "frontend-browser"
}
```

### Current user

- Method: `GET`
- Route: `/api/auth/me`
- Auth required: yes

### Logout

- Method: `POST`
- Route: `/api/auth/logout`
- Auth required: yes

## Catalog

### List categories

- Method: `GET`
- Route: `/api/catalog/categories`

### List products

- Method: `GET`
- Route: `/api/catalog/products`

Optional query examples:

- `?category=audio`
- `?brand=northstar-audio`
- `?featured=1`

### Single product

- Method: `GET`
- Route: `/api/catalog/products/{slug}`

Example:

```text
/api/catalog/products/northstar-a7-wireless-headphones
```

## Cart

### Get cart

- Method: `GET`
- Route: `/api/cart`
- Auth required: yes

### Add item to cart

- Method: `POST`
- Route: `/api/cart/items`
- Auth required: yes

Example body:

```json
{
  "product_id": 1,
  "product_variant_id": 1,
  "quantity": 2
}
```

### Update cart item quantity

- Method: `PATCH`
- Route: `/api/cart/items/{item}`
- Auth required: yes

Example body:

```json
{
  "quantity": 3
}
```

### Remove cart item

- Method: `DELETE`
- Route: `/api/cart/items/{item}`
- Auth required: yes

## Wishlist

### Get wishlist

- Method: `GET`
- Route: `/api/wishlist`
- Auth required: yes

### Add wishlist item

- Method: `POST`
- Route: `/api/wishlist/items`
- Auth required: yes

Example body:

```json
{
  "product_id": 2
}
```

### Remove wishlist item

- Method: `DELETE`
- Route: `/api/wishlist/items/{item}`
- Auth required: yes

## Checkout

### Create checkout order

- Method: `POST`
- Route: `/api/checkout`
- Auth required: yes

Example body:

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
  "notes": "Leave package at reception"
}
```