# Disney Characters API

A RESTful API built with Laravel 12 and PHP 8.4 that provides access to Disney character data stored in a local database.

This project follows a clean architecture approach using repositories, services, DTOs, request validation, and API resources to keep the codebase maintainable and scalable.

---

# Features

* Laravel 12
* PHP 8.4
* REST API
* Repository Pattern
* Service Layer
* DTOs (Data Transfer Objects)
* Form Request Validation
* API Resources
* Pagination
* Search Functionality
* MySQL Database
* Automated Testing (Unit & Feature Tests)
* Postman Collection Included

---

# Project Purpose

The API exposes Disney character data through a clean and structured interface.

Consumers can:

* Retrieve character lists
* Search characters by name
* Paginate results
* Consume standardized JSON responses

The application is API-only and does not provide any frontend or web pages.

---

# Architecture

The application follows a layered architecture:

```text
Controller
    ↓
Request Validation
    ↓
Service Layer
    ↓
Repository Layer
    ↓
Database
```

## Responsibilities

### Controllers

Handle incoming HTTP requests and return API responses.

### Requests

Validate incoming query parameters and request data.

### Services

Contain business logic and coordinate application operations.

### Repositories

Handle all database interactions.

### DTOs

Provide structured data transfer between layers.

### Resources

Transform models into API response formats.

---

# Project Structure

```text
app
├── DTOs
├── Http
│   ├── Controllers
│   ├── Requests
│   └── Resources
├── Models
├── Repositories
│   ├── Contracts
│   └── Implementations
├── Services
└── Providers

tests
├── Unit
└── Feature
```

---

# Installation

Clone the repository:

```bash
git clone https://github.com/your-username/disney-characters-api.git

cd disney-characters-api
```

Install dependencies:

```bash
composer install
```

Copy environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure your database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=disney
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

Start the application:

```bash
php artisan serve
```

---

# API Endpoints

Base URL:

```text
/api
```

## Get Characters

```http
GET /api/characters
```

Example:

```http
GET /api/characters?page=1
```

---

## Search Characters

```http
GET /api/characters?search=mickey
```

---

## Pagination

```http
GET /api/characters?page=2
```

---

## Custom Page Size

```http
GET /api/characters?per_page=50
```

---

## Combined Filters

```http
GET /api/characters?search=donald&per_page=20&page=1
```

---

# Sample Response

```json
{
    "data": [
        {
            "id": 1,
            "disney_id": 112,
            "name": "Achilles",
            "image_url": "https://example.com/image.png",
            "films": [],
            "tv_shows": [],
            "video_games": []
        }
    ],
    "links": {},
    "meta": {}
}
```

---

# API Only

This project does not provide web pages.

Accessing any non-API route returns:

```json
{
    "message": "Web routes are disabled. Use API endpoints only."
}
```

---

# Testing

The project includes both Unit Tests and Feature Tests.

## Test Structure

```text
tests
├── Unit
│   ├── DTOs
│   └── Repositories
│
└── Feature
    ├── Api
    └── Web
```

## Run Tests

```bash
php artisan test
```

or

```bash
vendor/bin/phpunit
```

## Testing Database

A dedicated MySQL testing database should be configured using `.env.testing`.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=disney_test
DB_USERNAME=root
DB_PASSWORD=
```

This ensures tests never interact with development or production data.

---

# Postman

A Postman collection is included to simplify API testing and exploration.

Import the collection into Postman and configure the environment variable:

```text
base_url=http://localhost:8000
```

---

# Future Improvements

Potential enhancements:

* API Versioning
* Swagger / OpenAPI Documentation
* Redis Caching
* Rate Limiting
* Authentication & Authorization
* Docker Support
* CI/CD Pipeline
* Monitoring & Logging
* Advanced Filtering

---

# Technology Stack

* PHP 8.4
* Laravel 12
* MySQL
* PHPUnit

---

# License

This project is licensed under the MIT License.
