# Project Implementation Plan — School ERP Student Directory

> **Source Document:** [Junior-Web-Developer-Assignment.pdf](file:///c:/dev/student%231/Junior-Web-Developer-Assignment.pdf)  
> **Assignment Title:** Junior Web Developer Assignment — School ERP Web App  
> **Suggested Effort:** 2–3 hours  
> **Target Deadline:** Today at 9:00 PM (local time)  
> **Delivery Target:** Fresh repository pushed to GitHub meeting 100% of functional, validation, usability, testing, and documentation requirements.

---

## 1. Project Overview & Scope

Build a clean, responsive **Student Directory** web application for a school administrator using fictional sample data and a local database.

### Explicit Scope Boundaries
- **In Scope:**
  - Seeded fictional classes and students stored in a local database.
  - Student directory displaying student **name**, **admission number**, and **class**.
  - Combined **search** (by name or admission number) and **filter** (by class) working together.
  - **Add Student** form with server-side validation, duplicate admission number rejection, inline field errors, and persistence across page reloads.
  - Desktop and phone browser usability (accessible labels, keyboard focus states, clear primary action, empty state for no matches).
  - Automated test(s) covering validation and/or filtering.
  - Complete `README.md` with setup instructions, sample data overview, test command, assumptions, and any unfinished items.
- **Out of Scope (per assignment):**
  - Sign-in / authentication / user accounts screen.

---

## 2. Tech Stack

### Document Preference
The assignment states:
> *"Laravel and MySQL are preferred. SQLite or an equivalent web stack is acceptable."*

### Chosen Stack (Matches Preferred Stack & Local Environment)
- **Language / Runtime:** PHP (installed locally via Herd Lite / PHP)
- **Backend Framework:** Laravel (MVC, Eloquent ORM, Migrations, Seeders, FormRequest Validation, Blade Templates)
- **Database (Local Development):** MySQL 8.4 (verified installed on system: `mysql Ver 8.4.9`)
- **Database (Automated Tests):** Dedicated MySQL test database or SQLite `:memory:` configured via `phpunit.xml` so running tests never alters local development records
- **Frontend & Styling:** Laravel Blade + Tailwind CSS (built via Vite / Node.js v22) for responsive desktop/mobile layouts, consistent spacing, and accessible focus rings
- **Automated Testing:** PHPUnit / Pest (`php artisan test`)
- **Version Control & Submission:** Git + GitHub repository

---

## 3. Scoring Rubric Alignment

| Evaluation Category | Weight | How We Maximize Score |
|---|---|---|
| **Working Features** | 35% | Seeded 2 classes + ≥6 students, full directory display, combined search + class filter, create student persisted to MySQL across reloads |
| **Validation & Data Handling** | 20% | `FormRequest` validation, trimmed inputs, DB-level `UNIQUE` constraints + friendly duplicate admission number error, `old()` input retention, PRG redirect pattern |
| **Interface Design & Usability** | 25% | Consistent spacing & readable typography, clear primary CTA, explicit field labels, visible keyboard focus indicators, inline field errors next to inputs, dedicated empty state, verified at desktop & phone widths |
| **Code Clarity, Test & README** | 20% | Clean MVC structure (models, migrations, seeders, FormRequest, controller, Blade partials), comprehensive feature tests (`php artisan test`), thorough `README.md` |

---

## 4. Detailed Feature & Requirement Specification

### 4.1 Database Schema & Sample Data Seeding
- **Requirement:** *"Seed two classes and at least six students. Each student has a name, admission number, and class."*
- **Requirement:** *"Use a local database and fictional data."*

#### Tables & Columns
1. **`school_classes`** *(Model: `SchoolClass` — avoids PHP reserved word `class` while presenting "Class" in the UI)*
   - `id` — Primary key (`bigint unsigned`, auto-increment)
   - `name` — `string(100)`, `unique`, not null (e.g., `"Grade 6 - Section A"`, `"Grade 7 - Section B"`)
   - `created_at`, `updated_at` — Timestamps

2. **`students`** *(Model: `Student`)*
   - `id` — Primary key (`bigint unsigned`, auto-increment)
   - `name` — `string(255)`, not null, indexed for search
   - `admission_number` — `string(50)`, **`unique`**, not null
   - `school_class_id` — Foreign key referencing `school_classes.id` (`constrained()->restrictOnDelete()` or `cascadeOnDelete()`), not null
   - `created_at`, `updated_at` — Timestamps

#### Seeded Fictional Data
- **2 Classes:**
  1. `Grade 6 - A`
  2. `Grade 7 - B`
- **8 Fictional Students (exceeds the "at least six" minimum, 4 per class):**
  - Diverse fictional names and realistic unique admission numbers (e.g., `ADM-2026-001` through `ADM-2026-008`) distributed evenly across both classes so both filtering and name/admission-number searching can be demonstrated clearly.
- **Seeder Strategy:**
  - Dedicated `SchoolClassSeeder` and `StudentSeeder` invoked from `DatabaseSeeder`.
  - Use idempotent `firstOrCreate` / `updateOrCreate` keyed on unique fields (`name` for classes, `admission_number` for students) so re-seeding is safe.

---

### 4.2 Student Directory, Search & Class Filter
- **Requirement:** *"Build a directory that shows those fields. Allow a search by student name or admission number and a filter by class. The search and filter should work together."*
- **Requirement:** *"Include an empty state for searches with no matches."*

#### Behavior & Query Design
- **Route:** `GET /` (aliased or routed to `StudentController@index`, e.g., `students.index`).
- **Displayed Fields per Student:**
  - **Name**
  - **Admission Number** (styled with tabular/monospace readability for quick scanning)
  - **Class** (resolved via eager-loaded `schoolClass` relationship to avoid N+1 queries)
- **Search (`search` query param):**
  - Matches against **either** `students.name` **or** `students.admission_number` using case-insensitive partial matching (`LIKE %term%`).
  - Input is trimmed (`trim`) before querying.
- **Filter by Class (`class_id` query param):**
  - Dropdown populated dynamically from `school_classes` ordered by name, with an `"All classes"` default option (`value=""`).
- **Combined Search + Filter:**
  - Implemented in an Eloquent query scope (e.g., `Student::query()->with('schoolClass')->filter($search, $classId)`):
    - When `class_id` is provided: `WHERE school_class_id = ?`
    - **AND** when `search` is non-empty: `AND (name LIKE ? OR admission_number LIKE ?)`
  - Preserves active `search` and `class_id` values in the form inputs and URL query string (`?search=...&class_id=...`) so refreshing or sharing the URL keeps the filtered view.
  - Provide a clear **"Reset" / "Clear filters"** action whenever a search term or class filter is active.
  - Display a concise result summary (e.g., `"Showing 3 of 8 students"`).
- **Empty State:**
  - When no students match the active search + filter combination, display a clear empty-state panel explaining that no matching records were found, showing the active query/class context, and providing a 1-click **"Clear search & filters"** button/link.

---

### 4.3 Add Student Form & Server-Side Validation
- **Requirement:** *"Add a form to create a student. Validate required fields, reject an admission number that already exists, and show helpful field errors. The saved student should appear in the directory."*
- **Requirement:** *"Confirm the saved record is still there after reloading."*
- **Requirement:** *"Label form fields, show keyboard focus, and place validation messages next to the relevant fields."*

#### Behavior & Validation Rules
- **Route:** `POST /students` (`StudentController@store`) using a dedicated `StoreStudentRequest` (`FormRequest`).
- **Input Normalization (`prepareForValidation`):**
  - Trim whitespace from `name` and `admission_number` (and collapse accidental surrounding spaces so `" ADM-2026-001 "` cannot bypass uniqueness).
- **Validation Rules:**
  - `name`: `['required', 'string', 'max:255']`
  - `admission_number`: `['required', 'string', 'max:50', 'unique:students,admission_number']`
  - `school_class_id`: `['required', 'integer', 'exists:school_classes,id']`
- **Custom Helpful Error Messages:**
  - Missing `name`: `"Please enter the student's full name."`
  - Missing `admission_number`: `"Please enter a unique admission number."`
  - Duplicate `admission_number`: `"This admission number already exists. Please use a different admission number."`
  - Missing/invalid `school_class_id`: `"Please select a valid class for the student."`
- **Error Rendering & Form UX:**
  - On validation failure, Laravel redirects back with errors and flashed `old()` input.
  - Each input displays its validation message **directly beneath/next to the field** (`@error('field')`), with `aria-invalid="true"` and `aria-describedby` linking the input to its error message.
  - Preserve `old('name')`, `old('admission_number')`, and `old('school_class_id')` so the administrator doesn't lose entered data.
- **Success Persistence:**
  - Insert record via Eloquent into MySQL `students` table.
  - Redirect (`302`) to `route('students.index')` (Post/Redirect/Get pattern) with a dismissible/clear flash status banner (e.g., `"Student [Name] ([Admission Number]) was added to [Class]."`).
  - Order the directory cleanly (e.g., newest created first or alphabetical, while ensuring the newly added student is immediately visible in the directory and survives browser reloads).

---

### 4.4 Interface Design, Accessibility & Responsive Layout
- **Requirement:** *"Make the pages usable in desktop and phone browsers. Keep the directory, search controls and add-student form easy to scan."*
- **Requirement:** *"Use consistent spacing, readable type and a clear primary action. Label form fields, show keyboard focus, and place validation messages next to the relevant fields."*
- **Requirement:** *"At desktop and phone widths, we will check that the directory, filters and form remain easy to use."*

#### Layout & Visual Design Plan
- **Single-Workspace Directory + Add-Student Layout (No Auth Gate):**
  - Clean header identifying the app: **School ERP — Student Directory** with total student & class count badges.
  - **Desktop (`lg` ≥ 1024px):** Balanced two-column layout:
    - **Left/Main Column (~65%):** Search & Class Filter toolbar + Student Directory table (Name, Admission Number, Class) + Empty State.
    - **Right/Side Column (~35%):** Sticky/prominent **Add Student** card with labeled inputs, inline validation errors, and a clear high-contrast primary submit button (**"Add Student"**).
  - **Tablet / Mobile (`375px` – `767px`):**
    - Stacks cleanly in a single column with zero horizontal scroll (`overflow-x` avoided).
    - Search input, class filter dropdown, and submit/reset buttons stack or wrap cleanly with full-width/comfortable touch targets (`min-height: 44px`).
    - Directory switches from a multi-column `<table>` on desktop (`md:table`) to scannable stacked student cards on mobile (`md:hidden`)—or a cleanly structured responsive list—so every student's Name, Admission Number, and Class is effortless to read on a 375px phone screen without horizontal table clipping.
    - Keep the Add Student form easy to locate on mobile (either an immediately accessible top/bottom section with a quick anchor button `"Add Student"` at the top so mobile users can jump straight to the form or scroll naturally).
- **Accessibility & Polish:**
  - Semantic HTML (`<header>`, `<main>`, `<section>`, `<form>`, `<label for="...">`, `<table>` with `<thead>`/`<th scope="col">`).
  - Explicit visible keyboard focus rings (`focus-visible:outline-2 focus-visible:outline-offset-2` / Tailwind `focus-visible:ring-2`) on every input, select, button, and link.
  - Consistent 4px/8px spacing scale, high-contrast neutral palette with one strong primary action color, crisp readable font sizes (`16px` minimum on form inputs on mobile to prevent iOS auto-zoom).

---

### 4.5 Automated Testing Plan
- **Requirement:** *"Include at least one automated test for validation or filtering."*
- **Requirement:** *"Share ... test command."*

#### Feature Tests (`tests/Feature/StudentDirectoryTest.php`)
Go beyond the 1-test minimum by covering all core behaviors:
1. **Directory & Seeded Data:** Displays seeded classes and students on the directory page.
2. **Search by Name:** Filters students matching a partial name (case-insensitive).
3. **Search by Admission Number:** Filters students matching an admission number.
4. **Filter by Class:** Shows only students belonging to the selected class.
5. **Combined Search + Class Filter:** Search term and class filter intersect properly; shows empty state when no student matches both criteria.
6. **Validation — Required Fields:** Submitting empty `name`, `admission_number`, or `school_class_id` fails with session validation errors for each missing field and creates no database record.
7. **Validation — Duplicate Admission Number:** Submitting an existing `admission_number` fails with a validation error on `admission_number` and does not insert a duplicate row.
8. **Create Student Persistence:** Submitting valid data stores the student in the database, redirects to the directory, and shows the new student on subsequent `GET` requests.

#### Test Command
```bash
php artisan test
```

---

### 4.6 Submission & Documentation Checklist
- **Requirement:** *"Share a repository link or ZIP with your source code, setup instructions, sample data, and test command. Briefly note your assumptions and any unfinished items. Use a local database and fictional data."*

#### `README.md` Must Include:
1. Project overview & tech stack (Laravel, PHP, MySQL, Tailwind CSS).
2. Prerequisites (PHP, Composer, MySQL, Node.js/npm).
3. Step-by-step local setup instructions (`.env` configuration for MySQL, database creation, `composer install`, `php artisan key:generate`, `npm install && npm run build`, `php artisan migrate --seed`, `php artisan serve`).
4. Sample data summary (the 2 seeded classes and 8 fictional students + admission numbers for quick manual testing).
5. Verification / test command (`php artisan test`) and what the tests cover.
6. Brief **Assumptions & Scope Notes** (e.g., authentication omitted per brief, admission numbers treated as unique case-insensitive strings, directory sorted newest-first or by name, etc.) and **Unfinished Items** (none expected, or transparently noted if any).

---

## 5. Implementation Roadmap (Target: Complete Before 9:00 PM Today)

| Phase | Tasks | Target Window |
|---|---|---|
| **Phase 1: Bootstrap & DB Setup** | Verify PHP/Composer/Laravel/MySQL CLI access; scaffold fresh Laravel project in workspace; configure `.env` for local MySQL database & `phpunit.xml` test DB; verify initial app boot. | 11:45 AM – 12:30 PM |
| **Phase 2: Data Layer & Seeding** | Create migrations (`school_classes`, `students` with unique `admission_number` & FK), Eloquent models (`SchoolClass`, `Student` with filter query scope), and seeders (2 classes, 8 fictional students). Run `migrate --seed` and verify in MySQL. | 12:30 PM – 1:15 PM |
| **Phase 3: Controller, Request & Routes** | Implement `StoreStudentRequest` (trimming, required/unique/exists rules, helpful custom messages) and `StudentController` (`index` with combined search + filter, `store` with PRG redirect + flash message). Wire `routes/web.php`. | 1:15 PM – 2:00 PM |
| **Phase 4: UI, Accessibility & Responsiveness** | Build Blade views with Tailwind CSS: header, search + class filter bar, desktop table + mobile card directory, empty state, sticky/accessible Add Student form with explicit labels, visible keyboard focus rings, and inline field errors. | 2:00 PM – 3:30 PM |
| **Phase 5: Automated Tests** | Write `tests/Feature/StudentDirectoryTest.php` covering seeding/display, search by name/admission number, class filter, combined search+filter + empty state, required validation, duplicate admission number rejection, and persistence. Run `php artisan test`. | 3:30 PM – 4:30 PM |
| **Phase 6: Browser QA & Polish** | Start local server and test in browser at desktop (~1280px+) and phone (~375px) widths: search, filter, combined, empty state, missing fields, duplicate admission number, valid add + hard reload persistence, keyboard-only Tab navigation. Fix any UI/UX rough edges. | 4:30 PM – 5:30 PM |
| **Phase 7: Documentation & GitHub Push** | Write comprehensive `README.md`, remove temporary/unused files, verify clean `git status` (`.env` ignored, `.env.example` accurate for MySQL), run final `php artisan test`, commit, and push to GitHub well before 9:00 PM. | 5:30 PM – 6:30 PM |

*(Buffer from 6:30 PM – 9:00 PM for final verification and repository link review.)*

---

## 6. Verification Checklist (Pre-Push Gate)

- [ ] Fresh Laravel + MySQL project runs cleanly from `php artisan migrate --seed`.
- [ ] Exactly 2 classes and ≥6 fictional students are seeded out of the box.
- [ ] Directory displays Name, Admission Number, and Class for all students.
- [ ] Search works by student name **and** by admission number.
- [ ] Class filter works independently **and** together with search.
- [ ] Searching/filtering with no matches renders a clear empty state.
- [ ] Add Student form rejects missing required fields with inline field errors next to the relevant fields.
- [ ] Add Student form rejects duplicate admission numbers with a helpful inline error.
- [ ] Newly created student appears in the directory and **remains present after reloading the page**.
- [ ] Keyboard navigation (`Tab`) shows visible focus indicators; all form inputs have proper `<label>`s.
- [ ] Desktop and phone browser widths (e.g., 1280px and 375px) are clean, legible, and free of horizontal overflow.
- [ ] No sign-in screen present (outside scope).
- [ ] `php artisan test` passes 100% with automated test(s) for validation and filtering.
- [ ] `README.md` documents setup instructions, sample data, test command, assumptions, and unfinished items.
- [ ] Code committed and pushed to GitHub before 9:00 PM.


---

## Actionable Directives for the AI Agent

1.  **Read this document entirely** before generating any code.
2.  When generating HTML/Blade, **always use the Tailwind classes specified** in the "Core Design Language" section.
3.  **Double-check your Google Fonts import.** Ensure `Inter`, `Space Grotesk`, `Poppins`, `Plus Jakarta Sans`, `Playfair Display`, and `Roboto` are nowhere in the code. Use `DM Sans` or `Figtree` instead.
4.  **Check your work against the AI Slop Blacklist.** If you find yourself writing a gradient or a glass effect, delete it and use a solid pastel color instead.
5.  Ensure the **desktop view looks like a professional SaaS admin panel**, while the **mobile view looks like a modern, friendly app** (similar to the provided screenshot).
6.  Write clean, semantic HTML and properly nested Tailwind classes.
7.  Use Laravel Blade directives (`@foreach`, `@if`) to simulate rendering a list of dummy student data to demonstrate the UI. Provide dummy data using PHP arrays in the blade file for preview purposes.
