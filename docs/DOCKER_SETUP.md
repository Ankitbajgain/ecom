# Docker Setup

This file explains how to run the full ecommerce workspace using Docker.

The Docker stack includes:

- frontend
- dashboard
- backend
- mysql
- phpmyadmin

## 1. Files involved

Main Docker files:

- `docker-compose.yml`
- `frontend/Dockerfile`
- `dashboard/Dockerfile`
- `backend/Dockerfile`
- `backend/docker/backend-entrypoint.sh`

## 2. What each service does

### `frontend`

Runs the customer Next.js app on port `3000`.

### `dashboard`

Runs the admin Next.js app on port `3001`.

### `backend`

Runs Laravel on port `8000`.

### `mysql`

Runs MySQL inside Docker.

Port mapping:

- host: `3307`
- container: `3306`

### `phpmyadmin`

Runs phpMyAdmin in the browser.

Open:

```text
http://localhost:8080
```

## 3. Default Docker database credentials

These are currently defined in `docker-compose.yml`:

```text
Database: ecom
User: ecom_user
Password: ecom_password
Root password: rootpassword
```

## 4. How to start everything

From the `ecom` folder run:

```bash
docker compose up --build
```

## 5. How to stop everything

```bash
docker compose down
```

If you also want to remove volumes:

```bash
docker compose down -v
```

Warning:

Using `-v` deletes Docker MySQL data for this stack.

## 6. App URLs when Docker is running

- Frontend: `http://localhost:3000`
- Dashboard: `http://localhost:3001`
- Backend: `http://localhost:8000`
- phpMyAdmin: `http://localhost:8080`

## 7. How backend startup works in Docker

The backend entrypoint does this:

1. copies `.env.example` if `.env` does not exist
2. runs `composer install`
3. waits for MySQL
4. generates app key if missing
5. runs migrations and seeders
6. starts Laravel server

## 8. phpMyAdmin login inside Docker

When opening phpMyAdmin at `http://localhost:8080`, use:

- server: `mysql`
- username: `root`
- password: `rootpassword`

You can also use:

- username: `ecom_user`
- password: `ecom_password`

## 9. Difference between Docker phpMyAdmin and hosted phpMyAdmin

There are 2 possible ways you may work:

### Option A: Local Docker phpMyAdmin

Use the phpMyAdmin service in Docker at `http://localhost:8080`.

### Option B: Hosted web phpMyAdmin

Use the phpMyAdmin website from your host.

In that case, Docker `phpmyadmin` is optional, but Laravel still needs the real hosted MySQL credentials.

## 10. Useful Docker commands

Rebuild containers:

```bash
docker compose up --build
```

Run in background:

```bash
docker compose up -d --build
```

See logs:

```bash
docker compose logs -f
```

See one service logs:

```bash
docker compose logs -f backend
```

## 11. Troubleshooting Docker

### If a port is already used

Change the host-side port in `docker-compose.yml`.

### If MySQL container starts slowly

This is normal on first run.

### If backend cannot connect to DB

Check that backend uses:

- host: `mysql`
- port: `3306`

inside Docker.

### If phpMyAdmin cannot open DB

Check:

- MySQL container is running
- `PMA_HOST` is `mysql`
- credentials match compose file