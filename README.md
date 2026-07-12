# Task 04 - Authentication with Laravel Sanctum

## Objective

Implement a secure authentication system for the admin using Laravel Sanctum with token-based authentication.

## What I Implemented

### 1. Installed Laravel Sanctum

Installed and configured Laravel Sanctum using:

```bash
php artisan install:api
```

Ran the migration to create the `personal_access_tokens` table.

---

### 2. Configured the User Model

Added the `HasApiTokens` trait to the `User` model to enable API token generation.

```php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
}
```

---

### 3. Created AdminSeeder

Created an `AdminSeeder` to insert a default administrator into the database.

The password is securely stored using `Hash::make()`.

---

### 4. Created AuthController

Implemented the following endpoints:

#### Register

- Validates user input.
- Creates a new user.
- Hashes the password before storing it.
- Returns a success response.

#### Login

- Validates email and password.
- Authenticates the user.
- Generates a Sanctum API token.
- Returns the token with the authenticated user.

#### Logout

- Deletes the current access token.
- Prevents the token from being used again.

---

### 5. Protected API Routes

Protected all volunteer routes using Sanctum middleware.

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('volunteers', VolunteerController::class);
});
```

Only authenticated users with a valid token can access these endpoints.

---

## Authentication Flow

1. The user registers (optional for learning purposes).
2. The user logs in using email and password.
3. Laravel verifies the credentials.
4. Sanctum generates a secure API token.
5. The client sends the token in every protected request.

Example:

```
Authorization: Bearer {token}
```

6. Sanctum validates the token before allowing access.
7. Logging out deletes the current token.

---

## Technologies Used

- Laravel 12
- Laravel Sanctum
- MySQL
- REST API

---

## Notes

- Passwords are never stored as plain text.
- Passwords are hashed using Laravel's `Hash::make()`.
- Protected routes return `401 Unauthorized` when accessed without a valid token.
- Sanctum stores hashed tokens inside the `personal_access_tokens` table.
