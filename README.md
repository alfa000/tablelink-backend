# Tablelink Big Data

## Installation

Follow these steps to set up the project:

1. Install dependencies:
```bash
composer install
```

2. Set up the database:
```bash
php artisan migrate:fresh --seed
```

3. Start the development server:
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

---

## API Endpoints

This project exposes a RESTful API for the dashboard application.

### Core resources

- `GET /api/users` – list users
- `POST /api/users` – create user
- `GET /api/users/{id}` – user detail
- `PATCH /api/users/{id}` – update user
- `DELETE /api/users/{id}` – remove user

- `GET /api/items` – list items
- `POST /api/items` – create item
- `GET /api/items/{id}` – item detail
- `PATCH /api/items/{id}` – update item
- `DELETE /api/items/{id}` – delete item

- `GET /api/transactions` – list, filterable by query parameters (`buyer`, `seller`, `item`, `period`)
- `POST /api/transactions` – create transaction
- `GET /api/transactions/{id}` – transaction detail
- `PATCH /api/transactions/{id}` – update
- `DELETE /api/transactions/{id}` – delete

### Analytics / metrics

- `GET /api/metrics/transactions?period=daily|weekly|monthly` – aggregate counts/volume
- `GET /api/metrics/items/trending?period=&limit=&by=count|volume` – trending items
- `GET /api/metrics/users/{user}/activity?role=buyer|seller&period=` – user activity

### Relationship queries

- `GET /api/relations/buyer/{buyer}/sellers`
- `GET /api/relations/seller/{seller}/buyers`
- `GET /api/relations/item/{item}/participants`

Refer to tests under `tests/Feature` for example usage.

> **Note:** the test suite uses an in-memory SQLite database by default. Make sure the PHP `pdo_sqlite` extension is enabled or adjust the `DB_CONNECTION` environment variable to a supported driver before running `vendor/bin/phpunit`.
