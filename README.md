# Laravel 13 API Starter

A Laravel 13 REST API starter with Sanctum token authentication, seeded test users, roles, divisions, and Pest tests.

## Requirements

- PHP 8.5
- Composer
- SQLite
- Node.js is not needed unless you choose to add a frontend SPA

## Setup

Manual setup:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed --force
```

On Windows, create `database/database.sqlite` before migrating if it does not exist (for example, `New-Item database/database.sqlite` in PowerShell).

Or use the provided Composer script, which runs the steps above for you:

```bash
composer setup
```

## Seeded Test Accounts

All seeded accounts use the password `password`.

| Name             | Email                 | Role             | Division |
| ---------------- | --------------------- | ---------------- |----------|
| Pia Proponent    | proponent@example.test   | proponent        | RICUD    |
| Carlo Chief      | chief@example.test       | division_chief   | RICUD    |
| Sofia Senior     | senior@example.test      | senior_officer   | RICUD    |
| Marco Manager    | pm@example.test          | project_manager  | RICUD    |
| Rita Proponent   | proponent2@example.test  | proponent        | RDMD     |
| Dina Chief       | chief2@example.test      | division_chief   | RDMD     |
| Samuel Senior    | senior2@example.test     | senior_officer   | RDMD     |
| Mila Manager     | pm2@example.test         | project_manager  | RDMD     |

## Provided Auth Endpoints

All API routes use the `/api/v1` prefix.

### Log in

`POST /api/v1/auth/login`

Request payload:

```json
{
  "email": "proponent@example.test",
  "password": "password"
}
```

Success response (`200`):

```json
{
  "token": "<plain-text-token>",
  "token_type": "Bearer",
  "user": {
    "id": 1,
    "name": "Pia Proponent",
    "email": "proponent@example.test",
    "role": "proponent",
    "division": "RICUD"
  }
}
```

- Invalid credentials return `401` with `{"message": "Invalid credentials."}`.
- Missing or invalid fields return `422` with validation errors for `email` and/or `password`.

### Current user

`GET /api/v1/auth/me`

Header: `Authorization: Bearer <token>`

Success response (`200`) is the user object:

```json
{
  "id": 1,
  "name": "Pia Proponent",
  "email": "proponent@example.test",
  "role": "proponent",
  "division": "RICUD"
}
```

Requests without a valid token return `401`.

### Log out

`POST /api/v1/auth/logout`

Header: `Authorization: Bearer <token>`

Success response is `204` with no content. The token used no longer authenticates.

## What Is Already Included

- `App\Enums\Role` backed enum: `proponent`, `division_chief`, `senior_officer`, `project_manager`
- `App\Enums\Division` backed enum: `RICUD`, `RDMD`
- `role` and `division` columns on the `users` table (defaults: `proponent` and `RICUD`)
- `User` model with Sanctum API tokens and `role` / `division` casts to the `Role` and `Division` enums
- Factory states: `divisionChief()`, `seniorOfficer()`, `projectManager()`, and `forDivision(Division $division)`
- `LoginRequest` validation and `AuthController` for the endpoints above
- Seeded test accounts and starter Pest tests in `tests/Feature/AuthTest.php`

## Tests and Code Style

```bash
php artisan test
php vendor/bin/pint --test
```

Run `php vendor/bin/pint` to fix formatting before finishing.

## License & attribution

This starter is released under the MIT License — Copyright (c) 2026 Jeremy Aliparo; see the `LICENSE` file for the full terms.

It is built on Laravel 13, Laravel Sanctum, Pest, and Pint. Third-party packages are installed via Composer and remain under their own licenses. See [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md) for Laravel skeleton/framework attribution and license text, and the note that this repository is not an official Laravel package and Laravel is a trademark of Taylor Otwell.

All seeded accounts, names, and emails are fictional test data (`@example.test` is a reserved test domain). This repository contains no production data, credentials, or confidential information.

