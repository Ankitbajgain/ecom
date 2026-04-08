# Project Flow

This file explains how the 3 applications work together.

## 1. High-level architecture

```text
Customer Browser
   |
   | visits storefront
   v
Frontend (Next.js)
   |
   | calls APIs
   v
Backend (Laravel)
   |
   | reads/writes data
   v
MySQL Database
   |
   | viewed through
   v
phpMyAdmin

Admin Browser
   |
   | visits dashboard
   v
Dashboard (Next.js)
   |
   | calls APIs
   v
Backend (Laravel)
```

## 2. Customer flow

Typical customer flow:

1. Open storefront
2. Browse categories and products
3. Open single product page
4. Add product to wishlist or cart
5. Go to checkout
6. Submit shipping details
7. Backend creates order

## 3. Admin flow

Typical admin flow:

1. Open dashboard
2. Log in
3. Manage products
4. Manage categories
5. Manage content
6. Review orders
7. Update operations later with real APIs

## 4. Backend flow

The backend acts as the central brain.

It handles:

- validation
- authentication
- business rules
- database access
- order creation
- cart and wishlist management

## 5. Database flow

MySQL stores all persistent data.

Examples:

- users
- products
- variants
- carts
- wishlists
- orders

phpMyAdmin is used to inspect or manage these tables manually.

## 6. Current development flow

Right now:

- backend routes are real
- frontend and dashboard have UI scaffolding
- some frontend/dashboard pages still use mock data
- next step is connecting UI directly to backend APIs