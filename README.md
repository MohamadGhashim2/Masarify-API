# Masarify API - Expense Tracking System

A robust RESTful API built with Laravel 11 for an expense tracking application. It provides secure user authentication, token management, and full CRUD operations for managing daily expenses with receipt image uploads.

## Tech Stack
* **Framework:** Laravel 11 (PHP)
* **Database:** SQLite (Configurable to MySQL/PostgreSQL)
* **Authentication:** Laravel Sanctum (Token-based)
* **API Formatting:** Laravel API Resources

## Key Features
* User registration and login with secure token generation.
* Protected routes ensuring users can only access their own data.
* Full CRUD functionality for expenses.
* File uploading system for expense receipts.
* Clean and standardized JSON responses.
* Postman collection included for easy testing and frontend integration.

## API Documentation

### 1. Authentication Endpoints
All protected routes require a Bearer Token in the header:
`Authorization: Bearer {token}`
`Accept: application/json`

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST   | `/api/register` | Register a new user | No |
| POST   | `/api/login` | Login and receive token | No |

**Register Payload Example:**
```json
{
  "name": "mohamad Ghashim",
  "email": "mohamad@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}


## 📸 Important: Uploading a Receipt (POST /expenses)
When creating a new expense with an image, you **MUST** send the request as `multipart/form-data` (Not Raw JSON).

**Required Fields:**
- `title` (String)
- `amount` (Numeric)
- `category` (String)
- `entry_date` (Date format: YYYY-MM-DD)
- `image` (File - jpeg, png, jpg - Max: 2MB) *[Optional]*

---

## 💡 Example Response (GET /expenses)
Thanks to Laravel API Resources, the data is returned clean and ready for the frontend:

```json
{
    "expenses": [
        {
            "id": 1,
            "title": "عشاء مطعم",
            "amount": 300,
            "category": "طعام",
            "date": "2026-03-26",
            "image_url": "[http://127.0.0.1:8000/storage/receipts/xyz.png](http://127.0.0.1:8000/storage/receipts/xyz.png)",
            "added_since": "2 hours ago"
        }
    ]
}


Method,     Endpoint,                   Description,                    Auth Required
GET,        /api/expenses/summary,      Get total amount and count,     Yes
GET,        /api/expenses,              Get all user expenses,          Yes
POST,       /api/expenses,              Create a new expense,           Yes
PUT,        /api/expenses/{id},         Update an expense,              Yes
DELETE,     /api/expenses/{id},         Delete an expense,              Yes


3. Creating an Expense (POST /api/expenses)
To upload an image, requests must be sent as multipart/form-data.

Required Fields:

title (String)

amount (Numeric)

category (String)

entry_date (Date: YYYY-MM-DD)

image (File: jpeg, png, jpg - Max 2MB) [Optional]

Successful Response Example (Cleaned via API Resource):

JSON

{
    "message": "Expense added successfully!",
    "expense": {
        "id": 1,
        "title": "Dinner",
        "amount": 300,
        "category": "Food",
        "date": "2026-03-26",
        "image_url": "[http://127.0.0.1:8000/storage/receipts/example.png](http://127.0.0.1:8000/storage/receipts/example.png)",
        "added_since": "2 hours ago"
    }
}



Note: A Postman collection file (Masarify_API.postman_collection.json) is included in the root directory for quick API testing.

🛠️ Local Setup Instructions

1. Clone the repository.

2. Run composer install.

3. Copy .env.example to .env and configure your database.

4. Run php artisan key:generate.

5. Run php artisan migrate.

6. Run php artisan storage:link (Crucial for displaying images).

7. Run php artisan serve.

