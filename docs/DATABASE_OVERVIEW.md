# Database Overview

This file explains the main database tables currently used by the ecommerce backend.

## Core user tables

### `users`

Stores all application users.

Important fields:

- `name`
- `email`
- `password`
- `role`
- `phone`
- `is_active`

Supported roles:

- `admin`
- `manager`
- `support`
- `customer`

### `personal_access_tokens`

Used by Laravel Sanctum for API authentication tokens.

## Catalog tables

### `brands`

Stores product brands.

### `categories`

Stores product categories.

This table supports parent-child relationships for nested category trees.

Example:

- Electronics
  - Audio

### `products`

Stores main product information.

Important fields:

- category relationship
- brand relationship
- name
- slug
- sku
- descriptions
- SEO fields
- status
- availability
- price
- stock

### `product_variants`

Stores variant combinations for products.

Examples:

- color
- size
- material

## Customer commerce tables

### `customer_addresses`

Stores saved shipping addresses for users.

### `carts`

One cart per user.

### `cart_items`

Items inside each cart.

### `wishlists`

One wishlist per user.

### `wishlist_items`

Items inside each wishlist.

## Order tables

### `orders`

Stores placed orders.

Important fields:

- order number
- status
- subtotal
- tax
- shipping
- total
- notes

### `order_items`

Stores item lines for each order.

## Laravel support tables

### `sessions`

Session storage.

### `cache`

Cache data.

### `jobs`

Queue jobs.

## Relationship summary

- one user can have many addresses
- one user has one cart
- one user has one wishlist
- one user can have many orders
- one category can have many products
- one brand can have many products
- one product can have many variants
- one cart can have many cart items
- one wishlist can have many wishlist items
- one order can have many order items