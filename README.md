# Customer & Invoice Management API

A professional Laravel REST API for managing customers and invoices, built with **Repository & Service patterns**, **Laravel Sanctum** authentication, **Swagger/OpenAPI** documentation, and comprehensive test coverage.

## Features

- JWT-like token authentication via Laravel Sanctum
- Full CRUD for Customers and Invoices
- Automatic invoice total calculation: `total = subtotal + tax - discount`
- Form Request validation with consistent JSON error responses
- Repository & Service layer architecture
- API Resources for clean JSON transformation
- Pagination & search for customer listing
- Swagger UI for browser-based API testing
- PHPUnit feature tests
- Docker support
- Postman collection included

## Tech Stack

- PHP 8.4
- Laravel 13
- Laravel Sanctum
- SQLite (default) / MySQL
- L5-Swagger (OpenAPI 3)
- PHPUnit

## Requirements

- PHP >= 8.3
- Composer
- SQLite extension (or MySQL)

## Quick Start

### 1. Clone & Install

```bash
git clone https://github.com/ahmedalzeerwebdeveloper-star/apis-task.git
cd apis-task
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Database Setup

**SQLite (default):**

```bash
touch database/database.sqlite
php artisan migrate
php artisan db:seed
```

**MySQL:** Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=apis_task
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run migrations and seeders:

```bash
php artisan migrate
php artisan db:seed
```

### 3. Generate Swagger Documentation

```bash
php artisan l5-swagger:generate
```

### 4. Run the Server

```bash
php artisan serve
```

API Base URL: `http://localhost:8000/api`

Swagger UI: `http://localhost:8000/api/documentation`

## Docker

```bash
docker compose up --build
```

The API will be available at `http://localhost:8000`.

## Default Seeded User

| Field    | Value              |
|----------|--------------------|
| Email    | admin@example.com  |
| Password | password           |

## API Response Format

All responses follow a consistent structure:

```json
{
  "status": true,
  "message": "Customer created successfully",
  "data": {}
}
```

Error response:

```json
{
  "status": false,
  "message": "Validation failed.",
  "errors": {
    "phone": ["The phone has already been taken."]
  }
}
```

## API Endpoints

### Authentication

| Method | Endpoint            | Auth | Description          |
|--------|---------------------|------|----------------------|
| POST   | /api/auth/register  | No   | Register new user    |
| POST   | /api/auth/login     | No   | Login & get token    |
| POST   | /api/auth/logout    | Yes  | Revoke current token |
| GET    | /api/auth/me        | Yes  | Get profile          |

### Customers

| Method | Endpoint              | Auth | Description                    |
|--------|-----------------------|------|--------------------------------|
| GET    | /api/customers        | Yes  | List (pagination & search)     |
| POST   | /api/customers        | Yes  | Create customer                |
| GET    | /api/customers/{id}   | Yes  | Get single customer            |
| PUT    | /api/customers/{id}   | Yes  | Update customer                |
| DELETE | /api/customers/{id}   | Yes  | Delete customer                |

### Invoices

| Method | Endpoint                            | Auth | Description              |
|--------|-------------------------------------|------|--------------------------|
| GET    | /api/customers/{id}/invoices        | Yes  | List customer invoices   |
| POST   | /api/invoices                       | Yes  | Create invoice           |
| GET    | /api/invoices/{id}                  | Yes  | Get single invoice       |
| PUT    | /api/invoices/{id}                  | Yes  | Update invoice           |
| DELETE | /api/invoices/{id}                  | Yes  | Delete invoice           |

## Example Requests

### Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'
```

### Create Customer

```bash
curl -X POST http://localhost:8000/api/customers \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Ahmed Ali","phone":"01012345678","email":"ahmed@example.com"}'
```

### Create Invoice

```bash
curl -X POST http://localhost:8000/api/invoices \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"customer_id":1,"invoice_number":"INV-2026-001","invoice_date":"2026-07-06","subtotal":1000,"tax":140,"discount":50}'
```

## Running Tests

```bash
php artisan test
```

## Project Architecture

```
app/
├── Contracts/Repositories/     # Repository interfaces
├── Repositories/               # Repository implementations
├── Services/                   # Business logic layer
├── Http/
│   ├── Controllers/Api/        # API controllers
│   ├── Requests/               # Form Request validation
│   └── Resources/              # API Resources
├── Models/                     # Eloquent models
└── Traits/ApiResponse.php      # Consistent JSON responses
```

## Postman Collection

Import `postman/Customer-Invoice-API.postman_collection.json` into Postman. The Login request automatically saves the token to collection variables.

## License

MIT
