# Transaction Dashboard API Documentation

## Overview

This API provides a RESTful interface to the Transaction Dashboard application, enabling interaction with users, items, and transactions. The API supports transaction analysis, filtering, trending insights, and relationship exploration.

**Base URL:** `http://localhost:8000/api`

---

## HTTP Status Codes

| Code | Meaning |
|------|---------|
| 200 | Success (GET, PATCH) |
| 201 | Created (POST) |
| 204 | No Content (DELETE) |
| 400 | Bad Request (validation failure) |
| 404 | Not Found (resource missing) |
| 422 | Unprocessable Entity (validation error) |
| 500 | Server Error |

---

## Response Format

All responses are JSON. Success responses include the resource or list of resources. Error responses include an `message` field.

### Success Response
```json
{
  "id": "uuid",
  "field": "value",
  ...
}
```

### Error Response
```json
{
  "message": "Error description"
}
```

---

## Users

### List Users

**GET** `/users`

Returns a paginated list of users.

#### Query Parameters
| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| page | integer | 1 | Page number |

#### Response
```json
{
  "data": [
    {
      "id": "uuid",
      "name": "John Doe",
      "email": "john@example.com",
      "type": "buyer",
      "created_at": "2026-02-27T10:00:00Z",
      "updated_at": "2026-02-27T10:00:00Z"
    }
  ],
  "links": { "first": "...", "last": "...", "prev": null, "next": "..." },
  "meta": { "current_page": 1, "last_page": 5, "per_page": 20, "total": 100 }
}
```

---

### Create User

**POST** `/users`

Creates a new user.

#### Request Body
```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "secret123",
  "type": "seller"
}
```

#### Request Validation
| Field | Rules |
|-------|-------|
| name | required, string, max 255 chars |
| email | required, email, unique |
| password | required, min 6 chars |
| type | optional, string |

#### Response (201)
```json
{
  "id": "uuid",
  "name": "Jane Doe",
  "email": "jane@example.com",
  "type": "seller",
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:00:00Z"
}
```

---

### Get User

**GET** `/users/{id}`

Retrieves a single user by ID.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | User ID |

#### Response (200)
```json
{
  "id": "uuid",
  "name": "Jane Doe",
  "email": "jane@example.com",
  "type": "seller",
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:00:00Z"
}
```

---

### Update User

**PATCH** `/users/{id}`

Updates a user. All fields are optional.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | User ID |

#### Request Body (example)
```json
{
  "name": "Jane Smith",
  "type": "buyer"
}
```

#### Response (200)
```json
{
  "id": "uuid",
  "name": "Jane Smith",
  "email": "jane@example.com",
  "type": "buyer",
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:05:00Z"
}
```

---

### Delete User

**DELETE** `/users/{id}`

Removes a user from the system.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | User ID |

#### Response (204 No Content)
```
(empty body)
```

---

## Items

### List Items

**GET** `/items`

Returns a paginated list of items.

#### Query Parameters
| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| page | integer | 1 | Page number |

#### Response (200)
```json
{
  "data": [
    {
      "id": "uuid",
      "item_code": "ITEM001",
      "item_name": "Widget A",
      "minimum_price": 100,
      "maximum_price": 500,
      "created_at": "2026-02-27T10:00:00Z",
      "updated_at": "2026-02-27T10:00:00Z"
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

### Create Item

**POST** `/items`

Creates a new item for sale.

#### Request Body
```json
{
  "item_code": "ITEM001",
  "item_name": "Premium Widget",
  "minimum_price": 100,
  "maximum_price": 500
}
```

#### Request Validation
| Field | Rules |
|-------|-------|
| item_code | required, string, unique |
| item_name | required, string |
| minimum_price | required, integer, ≥ 0 |
| maximum_price | required, integer, ≥ 0, ≥ minimum_price |

#### Response (201)
```json
{
  "id": "uuid",
  "item_code": "ITEM001",
  "item_name": "Premium Widget",
  "minimum_price": 100,
  "maximum_price": 500,
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:00:00Z"
}
```

---

### Get Item

**GET** `/items/{id}`

Retrieves a single item by ID.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | Item ID |

#### Response (200)
```json
{
  "id": "uuid",
  "item_code": "ITEM001",
  "item_name": "Premium Widget",
  "minimum_price": 100,
  "maximum_price": 500,
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:00:00Z"
}
```

---

### Update Item

**PATCH** `/items/{id}`

Updates an item. All fields are optional.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | Item ID |

#### Request Body (example)
```json
{
  "item_name": "Ultra Premium Widget",
  "maximum_price": 750
}
```

#### Response (200)
```json
{
  "id": "uuid",
  "item_code": "ITEM001",
  "item_name": "Ultra Premium Widget",
  "minimum_price": 100,
  "maximum_price": 750,
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:05:00Z"
}
```

---

### Delete Item

**DELETE** `/items/{id}`

Removes an item from the system.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | Item ID |

#### Response (204 No Content)
```
(empty body)
```

---

## Transactions

### List Transactions

**GET** `/transactions`

Returns a paginated list of transactions. Supports filtering by buyer, seller, item, and time period.

#### Query Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| page | integer | Page number (default: 1) |
| limit | integer | Page size (default: 20) |
| buyer, buyer_id | uuid | Filter by buyer ID |
| seller, seller_id | uuid | Filter by seller ID |
| item, item_id | uuid | Filter by item ID |
| period | string | Filter by period: `daily`, `weekly`, `monthly` |

#### Example Query
```
GET /transactions?buyer_id=uuid&seller_id=uuid&item_id=uuid&period=daily&limit=10&page=1
```

#### Response (200)
```json
{
  "data": [
    {
      "id": "uuid",
      "buyer_id": "uuid",
      "seller_id": "uuid",
      "item_id": "uuid",
      "quantity": 5,
      "price": 250,
      "buyer": { "id": "...", "name": "...", "email": "..." },
      "seller": { "id": "...", "name": "...", "email": "..." },
      "item": { "id": "...", "item_code": "...", "item_name": "..." },
      "created_at": "2026-02-27T10:00:00Z",
      "updated_at": "2026-02-27T10:00:00Z"
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

### Create Transaction

**POST** `/transactions`

Records a new transaction between a buyer and seller for an item.

#### Request Body
```json
{
  "buyer_id": "uuid",
  "seller_id": "uuid",
  "item_id": "uuid",
  "quantity": 5,
  "price": 250
}
```

#### Request Validation
| Field | Rules |
|-------|-------|
| buyer_id | required, exists in users |
| seller_id | required, exists in users, ≠ buyer_id |
| item_id | required, exists in items |
| quantity | required, integer, ≥ 1 |
| price | required, integer, ≥ 0 |

#### Response (201)
```json
{
  "id": "uuid",
  "buyer_id": "uuid",
  "seller_id": "uuid",
  "item_id": "uuid",
  "quantity": 5,
  "price": 250,
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:00:00Z"
}
```

---

### Get Transaction

**GET** `/transactions/{id}`

Retrieves a single transaction with full relationship details.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | Transaction ID |

#### Response (200)
```json
{
  "id": "uuid",
  "buyer_id": "uuid",
  "seller_id": "uuid",
  "item_id": "uuid",
  "quantity": 5,
  "price": 250,
  "buyer": { "id": "...", "name": "...", "email": "..." },
  "seller": { "id": "...", "name": "...", "email": "..." },
  "item": { "id": "...", "item_code": "...", "item_name": "..." },
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:00:00Z"
}
```

---

### Update Transaction

**PATCH** `/transactions/{id}`

Updates a transaction. All fields are optional.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | Transaction ID |

#### Request Body (example)
```json
{
  "quantity": 10,
  "price": 500
}
```

#### Response (200)
```json
{
  "id": "uuid",
  "buyer_id": "uuid",
  "seller_id": "uuid",
  "item_id": "uuid",
  "quantity": 10,
  "price": 500,
  "created_at": "2026-02-27T10:00:00Z",
  "updated_at": "2026-02-27T10:05:00Z"
}
```

---

### Delete Transaction

**DELETE** `/transactions/{id}`

Removes a transaction from the system.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| id | uuid | Transaction ID |

#### Response (204 No Content)
```
(empty body)
```

---

## Analytics & Metrics

### Transaction Metrics

**GET** `/metrics/transactions`

Returns aggregated transaction counts and volumes grouped by time period. Optional filters restrict the source transactions.

#### Query Parameters
| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| period | string | monthly | Grouping: `daily`, `weekly`, `monthly` |
| buyer_id | uuid | — | Only include transactions where this user was the buyer |
| seller_id | uuid | — | Only include transactions where this user was the seller |
| item_id | uuid | — | Only include transactions for this item |

#### Response (200)

**Daily:**
```json
[
  {
    "period": "2026-02-27",
    "count": 150,
    "volume": 12500
  },
  {
    "period": "2026-02-26",
    "count": 120,
    "volume": 10000
  }
]
```

**Weekly:**
```json
[
  {
    "year": 2026,
    "week": 9,
    "count": 1050,
    "volume": 87500
  }
]
```

**Monthly:**
```json
[
  {
    "year": 2026,
    "month": 2,
    "count": 4500,
    "volume": 375000
  }
]
```

---

### Trending Items

**GET** `/metrics/items/trending`

Returns the most active items by transaction count or volume.

#### Query Parameters
| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| period | string | (none) | Filter by: `daily`, `weekly`, `monthly` |
| limit | integer | 10 | Number of items to return (max recommended: 100) |
| by | string | count | Sort by: `count` (number of transactions) or `volume` (total value) |

#### Example Query
```
GET /metrics/items/trending?period=weekly&limit=5&by=volume
```

#### Response (200)
```json
[
  {
    "item_id": "uuid",
    "count": 250,
    "volume": 50000,
    "item": {
      "id": "uuid",
      "item_code": "ITEM001",
      "item_name": "Premium Widget",
      "minimum_price": 100,
      "maximum_price": 500,
      "created_at": "2026-02-27T10:00:00Z",
      "updated_at": "2026-02-27T10:00:00Z"
    }
  }
]
```

---

### User Activity

**GET** `/metrics/users/{user}/activity`

Returns transaction history for a user as buyer or seller.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| user | uuid | User ID |

#### Query Parameters
| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| role | string | buyer | View as: `buyer` or `seller` |
| period | string | (none) | Filter by: `daily`, `weekly`, `monthly` |

#### Example Query
```
GET /metrics/users/uuid/activity?role=seller&period=monthly
```

#### Response (200)
```json
[
  {
    "id": "uuid",
    "buyer_id": "uuid",
    "seller_id": "uuid",
    "item_id": "uuid",
    "quantity": 5,
    "price": 250,
    "buyer": { "id": "...", "name": "...", "email": "..." },
    "seller": { "id": "...", "name": "...", "email": "..." },
    "item": { "id": "...", "item_code": "...", "item_name": "..." },
    "created_at": "2026-02-27T10:00:00Z",
    "updated_at": "2026-02-27T10:00:00Z"
  }
]
```

---
### Additional Metrics Endpoint

**GET** `/metrics/users`

Returns a paginated list of users along with `purchases_count` and `sales_count` fields. Useful for leaderboards or user summary tables.

#### Query Parameters
| Parameter | Type | Default | Description |
|-----------|------|---------|-------------|
| limit | integer | 20 | Records per page |
| page | integer | 1 | Page number |

#### Response (200)
```json
{
  "data": [
    {
      "id": "uuid",
      "name": "...",
      "email": "...",
      "purchases_count": 10,
      "sales_count": 5,
      "created_at": "...",
      "updated_at": "..."
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```
## Relationship Queries

### Buyer's Sellers

**GET** `/relations/buyer/{buyer}/sellers`

Lists all sellers that a buyer has transacted with, including interaction counts.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| buyer | uuid | Buyer user ID |

#### Response (200)
```json
[
  {
    "seller_id": "uuid",
    "transactions": 15,
    "seller": {
      "id": "uuid",
      "name": "Alice Cooper",
      "email": "alice@example.com",
      "created_at": "2026-02-27T10:00:00Z",
      "updated_at": "2026-02-27T10:00:00Z"
    }
  }
]
```

---

### Seller's Buyers

**GET** `/relations/seller/{seller}/buyers`

Lists all buyers that a seller has transacted with, including interaction counts.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| seller | uuid | Seller user ID |

#### Response (200)
```json
[
  {
    "buyer_id": "uuid",
    "transactions": 8,
    "buyer": {
      "id": "uuid",
      "name": "Bob Smith",
      "email": "bob@example.com",
      "created_at": "2026-02-27T10:00:00Z",
      "updated_at": "2026-02-27T10:00:00Z"
    }
  }
]
```

---

### Item Participants

**GET** `/relations/item/{item}/participants`

Lists all buyers and sellers involved with a particular item.

#### URL Parameters
| Parameter | Type | Description |
|-----------|------|-------------|
| item | uuid | Item ID |

#### Response (200)
```json
{
  "buyers": [
    {
      "buyer_id": "uuid",
      "transactions": 20,
      "buyer": {
        "id": "uuid",
        "name": "Charlie Brown",
        "email": "charlie@example.com",
        "created_at": "2026-02-27T10:00:00Z",
        "updated_at": "2026-02-27T10:00:00Z"
      }
    }
  ],
  "sellers": [
    {
      "seller_id": "uuid",
      "transactions": 30,
      "seller": {
        "id": "uuid",
        "name": "Diana Ross",
        "email": "diana@example.com",
        "created_at": "2026-02-27T10:00:00Z",
        "updated_at": "2026-02-27T10:00:00Z"
      }
    }
  ]
}
```

---

## Error Handling

All error responses follow a consistent format:

### Validation Error (422)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."],
    "password": ["The password must be at least 6 characters."]
  }
}
```

### Not Found (404)
```json
{
  "message": "Not found"
}
```

### Server Error (500)
```json
{
  "message": "Internal server error"
}
```

---

## Development & Testing

Run tests to verify all endpoints:

```bash
php vendor/bin/phpunit
```

Check specific feature tests:

```bash
php vendor/bin/phpunit --filter TransactionApiTest
php vendor/bin/phpunit --filter AnalyticsApiTest
php vendor/bin/phpunit --filter ResourceApiTest
```

---

## Quick Start for Frontend

### Example: Get trending items for the past week

```javascript
const response = await fetch('/api/metrics/items/trending?period=weekly&limit=10&by=volume');
const trendingItems = await response.json();
```

### Example: Get buyer's transaction history

```javascript
const response = await fetch('/api/metrics/users/{userId}/activity?role=buyer&period=monthly');
const purchases = await response.json();
```

### Example: Explore relationships for an item

```javascript
const response = await fetch('/api/relations/item/{itemId}/participants');
const { buyers, sellers } = await response.json();
```

---

**Version:** 1.0  
**Last Updated:** February 27, 2026
