# FinTrack AI

FinTrack AI is a Laravel 10 + Blade personal-finance application for recording and reviewing income and expenses.

## Requirements

- PHP 8.1+
- Composer
- MySQL/MariaDB

## Setup

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Configure `DB_*` in `.env`, then run:

```powershell
php artisan migrate --seed
php artisan serve
```

The demo account is `demo@example.com` with password `password`. Change it before using the application with real data.

## AI configuration

Set `AI_API_KEY` in `.env`. Gemini is the default provider; `AI_PROVIDER=gemini`, `AI_MODEL=gemini-3-flash-preview`, and `AI_API_URL=https://generativelanguage.googleapis.com/v1beta` may be set explicitly. The chat page records messages and reports a clear configuration error when no key is configured; it never invents transaction data. The manual transaction flow remains available without AI.

## Included features

- Registration, login, logout, and one main account per user.
- User-scoped dashboard balance, income, expenses, and recent transactions.
- Manual transaction create, edit, list, filter-ready pagination, and delete.
- System categories and category/type ownership checks.
- AI chat message persistence with an explicit unconfigured-provider state.
- Migrations and demo seed data for accounts, categories, chat messages, transactions, budgets, saving goals, and insights.

The supplied `dump-fintrack_ai-202610272340.sql` is preserved as a reference. Migrations are the source of truth for a clean Laravel installation.

## Validation

```powershell
php artisan route:list
php artisan test
```

The current environment has PDO MySQL but no SQLite driver, so clean database migration validation requires a configured MySQL/MariaDB instance.
