# School ERP — Student Directory

A clean, responsive **Student Directory** web application built for a school administrator using **Laravel**, **MySQL**, **Blade**, and **Tailwind CSS** (compiled via **Vite**).

## Features

- **Seeded Student Directory:** Displays each student's **Name**, **Admission Number**, and **Class** (no sign-in screen, per assignment scope).
- **Combined Search & Class Filter:** Search by student name or admission number (case-insensitive partial match) alongside filtering by class; both filters work together and preserve URL query parameters.
- **Dedicated Empty State:** Displays a clear message and a one-click **Clear search & filters** action when no records match.
- **Add Student Form & Validation:** Server-side validation (`StoreStudentRequest`) trims whitespace, enforces required fields, rejects duplicate admission numbers (case-insensitively across both MySQL and SQLite), retains `old()` input on error, displays accessible inline field errors (`aria-invalid` / `aria-describedby`), and persists records to MySQL across reloads via Post/Redirect/Get.
- **Responsive & Accessible UI:** Desktop data table (`>= 768px`), scannable mobile stacked cards (`< 768px`) with zero horizontal overflow, explicit `<label>` elements, `44px+` touch targets, and visible keyboard `Tab` focus rings.

---

## Tech Stack

- **PHP:** 8.5+ (compatible with PHP 8.3+)
- **Backend Framework:** Laravel 13
- **Database (Local Development):** MySQL 8.4
- **Database (Automated Tests):** SQLite `:memory:` (configured in `phpunit.xml` so tests never modify local development data)
- **Frontend & Styling:** Laravel Blade + Tailwind CSS v4 (`@tailwindcss/vite`) + Figtree font
- **Testing:** PHPUnit (`php artisan test`)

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

Run the full automated test suite with:

```bash
php artisan test
```

### Test Coverage (`tests/Feature/StudentDirectoryTest.php`)
- Displays seeded classes and students on `GET /`.
- Filters by partial student name (case-insensitive).
- Filters by admission number.
- Filters by selected class.
- Combines search and class filter together and renders the empty state when no records match.
- Rejects missing required fields with inline validation errors and `aria-invalid="true"`.
- Rejects duplicate admission numbers (including surrounding whitespace and different casing).
- Rejects non-existent class IDs.
- Persists newly added students and confirms they remain visible after reloading.

Tests run against an isolated in-memory SQLite database configured in `phpunit.xml` and leave local MySQL records untouched.

---

## Assumptions & Scope Notes

- **No Authentication:** A sign-in/account screen is explicitly outside the assignment scope, so the directory opens directly at `/`.
- **Unique Case-Insensitive Admission Numbers:** Admission numbers are trimmed and enforced as unique case-insensitively in `StoreStudentRequest` (in addition to a database-level `UNIQUE` index on `students.admission_number`).
- **Directory Ordering:** Students are listed newest-first (`orderByDesc('id')`) so newly added students appear immediately at the top of the directory.
- **Validation UX:** The Add Student form includes `novalidate` alongside native `required` attributes so submissions with missing fields always render consistent, accessible server-side inline errors beneath each field.
- **Unfinished Items:** None — all requested features, validation rules, responsive layouts, automated tests, and documentation items are complete.
