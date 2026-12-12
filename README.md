# School ERP - Student Directory

A clean, responsive **Student Directory** web application built for a school administrator using **Laravel**, **MySQL**, **Blade**, and **Tailwind CSS** (compiled via **Vite**).

## Features

- **Seeded Student Directory:** Displays each student's **Name**, **Admission Number**, and **Class** (no sign-in screen, per assignment scope).
- **Combined Search & Class Filter:** Search by student name or admission number (case-insensitive partial match with escaped `LIKE` wildcards) alongside filtering by class; both filters work together, paginate cleanly (`25` students per page), and preserve URL query parameters.
- **Dedicated Empty State:** Displays a clear message and a one-click **Clear search & filters** action when no records match, including invalid or unknown class filter IDs.
- **Add Student Form & Validation:** Server-side validation (`StoreStudentRequest`) trims ASCII and Unicode whitespace, guards against non-scalar payloads, enforces required and max-length rules, rejects duplicate admission numbers (case-insensitively across both MySQL and SQLite, plus a controller fallback catching `UniqueConstraintViolationException` on concurrent inserts), retains `old()` input on error, displays accessible inline field errors (`aria-invalid` / `aria-describedby`), and persists records to MySQL across reloads via Post/Redirect/Get.
- **Responsive & Accessible UI:** Desktop data table (`>= 768px`), scannable mobile stacked cards (`< 768px`) with zero horizontal overflow, explicit `<label>` elements, `44px+` touch targets, and visible keyboard `Tab` focus rings.

---

## Tech Stack

- **PHP:** ^8.3
- **Backend Framework:** Laravel 13
- **Database (Local Development):** MySQL 8.4
- **Database (Automated Tests):** SQLite `:memory:` (configured in `phpunit.xml` so tests never modify local development data)
- **Frontend & Styling:** Laravel Blade + Tailwind CSS v4 (`@tailwindcss/vite`) + Figtree font
- **Testing:** PHPUnit (`php artisan test`)

---

## Project Structure

Key application files (standard Laravel framework boilerplate lives in `config/`, `bootstrap/`, and `public/`):

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── StudentController.php        # Directory listing (search + class filter) & student creation
│   └── Requests/
│       └── StoreStudentRequest.php      # Input trimming, validation rules & custom field error messages
└── Models/
    ├── SchoolClass.php                  # Class model (school_classes table)
    └── Student.php                      # Student model, schoolClass() relation & scopeFilter() query scope
database/
├── migrations/
│   ├── 2026_12_12_000001_create_school_classes_table.php
│   └── 2026_12_12_000002_create_students_table.php
└── seeders/
    ├── DatabaseSeeder.php
    ├── SchoolClassSeeder.php            # Seeds Grade 6 - A & Grade 7 - B
    └── StudentSeeder.php                # Seeds 8 fictional students idempotently
resources/
├── css/app.css                          # Tailwind CSS v4 theme (Figtree font) & base select/scroll rules
├── js/app.js                            # Moves focus to first invalid field after validation redirect
└── views/
    ├── components/                      # Reusable UI primitives (layout, card, button, form-field, badges, pagination)
    └── students/
        ├── index.blade.php              # Main workspace layout composing the partials below
        └── partials/
            ├── summary-cards.blade.php          # Students & classes summary cards
            ├── filter-bar.blade.php             # Combined search + class filter form
            ├── directory-table.blade.php        # Desktop table view
            ├── directory-mobile-list.blade.php  # Mobile stacked card view
            ├── empty-state.blade.php            # Zero-results empty state
            └── add-student-form.blade.php       # Add Student form with inline errors
routes/
└── web.php                              # GET / (students.index) and POST /students (students.store)
docker/
└── entrypoint.sh                        # Container startup (Apache port binding, migrate --seed, cache)
Dockerfile                               # Multi-stage Vite + PHP 8.4 Apache image for Render
render.yaml                              # Render Blueprint config (with TiDB Cloud SSL env vars)
tests/
└── Feature/
    └── StudentDirectoryTest.php         # Feature tests for display, filtering, validation & persistence
```

---

## Prerequisites

- PHP `^8.3` with `pdo_mysql` and `pdo_sqlite` extensions enabled
- Composer
- MySQL Server (e.g. MySQL 8.x)
- Node.js & npm

---

## Local Setup Instructions

1. **Install PHP and Node dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Configure environment variables:**
   Copy `.env.example` to `.env` if it does not already exist, then generate an application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Update the MySQL connection settings in `.env` as needed for your local MySQL instance:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=school_erp
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Create the local MySQL database:**
   ```sql
   CREATE DATABASE IF NOT EXISTS school_erp;
   ```

4. **Run migrations and seed sample data:**
   ```bash
   php artisan migrate --seed
   ```

5. **Build frontend assets:**
   ```bash
   npm run build
   ```

6. **Start the local development server:**
   ```bash
   php artisan serve
   ```
   Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

---

## Sample Data Overview

Running `php artisan migrate --seed` (via `SchoolClassSeeder` and `StudentSeeder`) seeds **2 classes** and **8 fictional students** idempotently:

### Seeded Classes
- `Grade 6 - A`
- `Grade 7 - B`

### Seeded Students

| Name | Admission Number | Class |
|---|---|---|
| Aarav Mehta | `ADM-2026-001` | Grade 6 - A |
| Sofia Alvarez | `ADM-2026-002` | Grade 6 - A |
| Liam O'Connor | `ADM-2026-003` | Grade 6 - A |
| Zoya Khan | `ADM-2026-004` | Grade 6 - A |
| Noah Takahashi | `ADM-2026-005` | Grade 7 - B |
| Maya Patel | `ADM-2026-006` | Grade 7 - B |
| Ethan Brooks | `ADM-2026-007` | Grade 7 - B |
| Chloe Mensah | `ADM-2026-008` | Grade 7 - B |

---

## Running Automated Tests

If you want to also view the app in a browser, make sure `npm run build` has been run at least once; `tests/TestCase.php` calls `$this->withoutVite()`, so `php artisan test` passes cleanly even on a fresh clone before building assets.

Run the full automated test suite with:

```bash
php artisan test
```

### Test Coverage (`tests/Feature/StudentDirectoryTest.php`)
- Displays seeded classes and students on `GET /` and bounds query count (no N+1 queries).
- Filters by partial student name (case-insensitive), admission number, and selected class.
- Combines search and class filter together, escapes SQL `LIKE` wildcards (`%`, `_`, `!`), and renders the empty state for unmatched filters or unknown `class_id` values.
- Paginates large student sets (`25` per page), preserves filter query strings, and redirects out-of-range `?page=...` requests to the last valid page.
- Handles malformed array query parameters (`?search[]=...`, `?page[]=...`) and array POST payloads safely without server errors.
- Rejects missing required fields (including Unicode whitespace), enforces max field lengths, rejects duplicate admission numbers (case-insensitive + trimmed), rejects non-existent class IDs, and retains `old()` input across reloads.
- Persists newly added students and confirms they remain visible after reloading.

Tests run against an isolated in-memory SQLite database configured in `phpunit.xml` and leave local MySQL records untouched.

---

## Assumptions & Scope Notes

- **No Authentication:** A sign-in/account screen is explicitly outside the assignment scope, so the directory opens directly at `/`.
- **Unique Case-Insensitive Admission Numbers:** Admission numbers are trimmed and normalized to uppercase (`Str::upper`) in `StoreStudentRequest` and checked case-insensitively (`LOWER(admission_number)`) alongside a database-level `UNIQUE` index on `students.admission_number`, so entries like `adm-2026-009` are stored and displayed consistently as `ADM-2026-009`. `StudentController::store()` also catches `UniqueConstraintViolationException` to handle concurrent duplicate submissions gracefully. (Note: MySQL's `utf8mb4_unicode_ci` collation enforces case-insensitive uniqueness at the DB constraint level too, whereas SQLite's default binary collation relies on the request-level check.)
- **Directory Ordering & Pagination:** Students are listed newest-first (`orderByDesc('id')`) and paginated at 25 records per page so newly added students appear immediately at the top while keeping large directories bounded.
- **Validation UX:** The Add Student form includes `novalidate` alongside native `required` attributes so submissions with missing fields always render consistent, accessible server-side inline errors beneath each field.
- **Unfinished Items:** None - all requested features, validation rules, responsive layouts, automated tests, and documentation items are complete.

---

## Live Deployment (Free: Render + TiDB Cloud Starter)

This repository includes [Dockerfile](Dockerfile), [docker/entrypoint.sh](docker/entrypoint.sh), and [render.yaml](render.yaml) for zero-cost deployment on **Render** (free Docker web service) backed by **TiDB Cloud Starter** (free MySQL-compatible cluster over TLS via `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`).

1. Create a free **TiDB Cloud Starter** cluster, create a database (e.g., `school_erp`), and copy its host, port (`4000`), username, and password.
2. In **Render**, create a **Blueprint** (or **Web Service -> Docker**) pointing to this GitHub repository.
3. Set the required environment variables (`APP_KEY` from `php artisan key:generate --show`, `APP_URL`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
4. On boot, the container builds/serves Vite assets, runs `php artisan migrate --seed --force`, caches config/routes/views, and exposes `/up` for health checks or uptime monitoring.
