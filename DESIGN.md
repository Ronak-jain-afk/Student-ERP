# DESIGN.md - School ERP Student Directory UI

## Project Overview
Build the **School ERP Student Directory** web application using **Laravel Blade** and **Tailwind CSS** (compiled via Vite).

The target user is a school administrator. The application must be fast to scan, accessible on both desktop and phone browsers, and strictly focused on the assignment requirements:
- Viewing the seeded student directory (**Name**, **Admission Number**, **Class**)
- Searching by **student name or admission number** combined with **filtering by class**
- Creating a new student via an **Add Student** form with clear validation and duplicate admission number rejection
- No sign-in or multi-page ERP shell (outside assignment scope)

**Design Inspiration:** Adapt the clean, approachable, rounded card aesthetic and pastel icon-badge accents from the reference image (`design-ref.jpg`) into a focused, single-workspace School ERP Student Directory for desktop and mobile browsers—keeping its deep indigo header, crisp white surface cards, and pastel summary accents while stripping out unrelated mobile portal navigation chrome.

![design-ref.jpg](design-ref.jpg)

---

## Section 1: Guardrails ("AI Slop" Blacklist)
Avoid generic, low-craft UI patterns:

1. **No "Purple-to-Pink" or "Blue-to-Cyan" Gradients:** Use solid, clean surfaces (`bg-indigo-900` header, `bg-slate-50` page canvas, `bg-white` cards).
2. **No Glassmorphism (Frosted Glass):** Do not use `backdrop-blur` with translucent backgrounds. Use solid, opaque card surfaces.
3. **No 3D Blobs or Generic Illustrations:** Do not add floating 3D shapes or unDraw-style illustrations.
4. **No Heavy or Glowing Drop Shadows:** Use subtle elevation only (`shadow-sm` and `border border-slate-200/80`).
5. **No Low-Contrast Text:** Never use faint gray text (`text-gray-400`) for primary labels or table data. Maintain WCAG AA contrast (`text-slate-800`, `text-slate-600`).
6. **No "Bootstrap Default" Styling:** Avoid sharp square boxes, default `#007bff` buttons, or harsh black borders.
7. **No Cluttered Interfaces:** Use generous spacing (`p-5` / `p-6`, `gap-6`) and keep only real, working features.
8. **No Distracting Animations:** Keep transitions fast and subtle (`transition-colors duration-150`).
9. **No Emojis in the UI:** Do not render emojis anywhere in the Blade templates (use crisp Heroicons SVGs instead).
10. **No Decorative Arrows on Every Button:** Only use icons where they clarify function (e.g., search magnifier, plus icon).
11. **No Random Glows:** Never add colored neon/glow shadows.
12. **No Decorative Pills Above or Beside Headlines:** Keep headings clean and unembellished.
13. **No Interpuncts:** Avoid decorative middle dots (`·`) between words in headings or labels.

---

## Section 2: Core Design Language

### 1. Color Palette (Tailwind)
- **Primary Brand & Header:** Deep Indigo (`bg-indigo-900` for the top header band; `bg-indigo-600 hover:bg-indigo-700` for primary action buttons; `indigo-600` for focus rings).
- **Page Canvas:** Soft neutral slate (`bg-slate-50`).
- **Primary Content Surfaces:** Clean white (`bg-white`) with subtle borders (`border border-slate-200/80`) for the directory table, mobile student cards, search/filter bar, and Add Student form.
- **Summary Card Accents (Inspired by `design-ref.jpg`):** Soft pastel backgrounds used *only* on the real database summary cards (max 2–3 cards):
  - `bg-indigo-50 border-indigo-100` with `bg-indigo-600 text-white` circular icon badge (Total Students)
  - `bg-sky-50 border-sky-100` with `bg-sky-600 text-white` circular icon badge (Classes)
  - `bg-emerald-50 border-emerald-100` with `bg-emerald-600 text-white` circular icon badge (Matching Results, when filtered)
- **Class Tag Accents:** Subtle tinted tags for the two classes (e.g., `bg-indigo-50 text-indigo-800 border border-indigo-200/70` or `bg-sky-50 text-sky-800 border border-sky-200/70`) for fast visual scanning.
- **Semantic States:**
  - **Success Banner:** `bg-emerald-50 border-emerald-200 text-emerald-900`
  - **Validation Error:** `border-rose-500 text-rose-700 bg-rose-50/40` with inline error copy in `text-rose-600`
- **Typography Colors:** `text-slate-900` / `text-slate-800` for primary text, `text-slate-600` for secondary text and labels.

### 2. Typography
- **Excluded Fonts:** Do not use Inter, Space Grotesk, Poppins, Plus Jakarta Sans, Playfair Display, or Roboto.
- **Approved Font Families:**
  - **Primary:** `Figtree` or `DM Sans` (clean, legible geometric sans-serifs matching the friendly rounded aesthetic of `design-ref.jpg`)
  - **Fallback:** `system-ui, -apple-system, sans-serif`
- **Hierarchy:**
  - Header App Title: `text-xl sm:text-2xl font-bold text-white tracking-tight`
  - Section Titles: `text-lg font-semibold text-slate-900`
  - Card / Form Subtitles: `text-sm text-slate-600`
  - Form Labels: `text-sm font-medium text-slate-800`
  - Admission Numbers: `font-mono text-sm text-slate-700` (tabular readability for scanning codes like `ADM-2026-001`)

### 3. Shapes & Consistency
- **Main Cards / Containers:** `rounded-2xl`
- **Inputs, Selects & Buttons:** `rounded-xl` (consistent across search, filter, and Add Student form—avoid mixing `rounded-full` inputs with `rounded-xl` form fields)
- **Circular Icon Badges:** `w-10 h-10 rounded-full flex items-center justify-center shrink-0` (for summary cards and empty-state icon)
- **Class Tags:** `rounded-lg px-2.5 py-1 text-xs font-medium`

---

## Section 3: Layout Architecture (Responsive, Single-Workspace)

No fake sidebars, notification bells, user avatars, hamburger menus, or bottom navigation bars. Every visible element must correspond to a real, working feature.

### Top Header Band (Desktop & Mobile)
- Solid Deep Indigo banner (`bg-indigo-900 text-white`) containing:
  - Application title: **School ERP — Student Directory**
  - Brief subtitle: **Manage and search student enrollment records**
  - On mobile (`md:hidden`), an optional quick anchor link (**Add Student**) that smoothly jumps to `#add-student-form` so mobile users don't have to hunt for the form.

### Real Summary Strip
- Compact responsive grid (`grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4`) directly under the header displaying **real database metrics**:
  1. **Total Students** (count from `students` table)
  2. **Classes** (count from `school_classes` table)
  3. **Showing Results** (active filtered count vs. total)

### Main Workspace Grid
- **Desktop (`lg` ≥ 1024px):** Two-column layout (`grid-cols-1 lg:grid-cols-12 gap-6 items-start`):
  - **Left / Main Column (`lg:col-span-8`):** Unified Search & Class Filter bar + Student Directory (or Empty State).
  - **Right / Side Column (`lg:col-span-4 lg:sticky lg:top-6`):** Add Student Form card, always visible and easy to scan alongside the directory.
- **Mobile (`375px` – `1023px`):**
  - Clean single-column vertical stack with zero horizontal overflow.
  - Minimum `44px` (`min-h-[44px]`) touch targets on all buttons, links, inputs, and selects.
  - Form inputs use `text-base` (`16px`) on small screens to prevent iOS Safari auto-zoom.

---

## Section 4: Core UI Components

### 1. Unified Search & Class Filter Bar
Search by name/admission number and filter by class **must work together** via one `<form method="GET" action="{{ route('students.index') }}">`:
- **Layout:** Clean white card (`bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5`).
- **Controls (with explicit `<label for="...">` above each control):**
  1. **Search Input (`name="search"`):** Labeled `"Search student"`, placeholder `"Name or admission number..."`, preserves `request('search')`.
  2. **Class Filter (`name="class_id"`):** `<select>` labeled `"Filter by class"`, default option `"All classes"` (`value=""`), followed by seeded classes ordered by name, preserving `request('class_id')`.
  3. **Primary Filter Action:** Submit button (**"Search"** / **"Apply"**) styled consistently (`min-h-[44px] rounded-xl bg-indigo-600 text-white`).
  4. **Reset Action:** Shown whenever `search` or `class_id` is active—a clear secondary link (**"Reset"**) pointing back to `route('students.index')`.
- *(Optional progressive enhancement: keep standard `GET` submission working 100% without JS, and optionally auto-submit the `<select>` on change while preserving the `search` value.)*

### 2. Student Directory (Required Fields Only)
Displays strictly the three assignment fields: **Name**, **Admission Number**, and **Class**.
- **Desktop View (`hidden md:block`):**
  - White card wrapper: `bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden`
  - Accessible `<table>` with `<thead>` (`bg-slate-50 border-b border-slate-200 text-slate-600 text-xs font-semibold uppercase tracking-wider`) and `<th scope="col">` headers:
    - **Student Name**
    - **Admission Number**
    - **Class**
  - Rows: `border-b border-slate-100 last:border-b-0 hover:bg-slate-50/80 transition-colors duration-150`
- **Mobile View (`md:hidden space-y-3`):**
  - Do not use a horizontally scrolling table.
  - Render each student as a scannable white card (`bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4`):
    - Top row: **Student Name** (`font-semibold text-slate-900`) and **Class** tag aligned cleanly
    - Bottom row: Labeled **Admission Number** (`text-xs text-slate-500` label + `font-mono text-sm text-slate-800` value)

### 3. Empty State (Required)
Rendered whenever the active search and/or class filter returns **0 matching students**:
- White card (`bg-white rounded-2xl border border-slate-200/80 shadow-sm p-8 text-center`)
- Circular soft-indigo icon badge (`w-12 h-12 rounded-full bg-indigo-50 text-indigo-600 mx-auto`)
- Clear heading: **"No matching students found"**
- Helpful context text summarizing the active search/filter (e.g., *"Try adjusting your search term or selecting a different class."*)
- Clear action button/link: **"Clear search & filters"** linking to `route('students.index')`

### 4. Add Student Form & Validation UX (Required)
- **Card Container (`id="add-student-form"`):** `bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6`
- **Success Banner:** When `session('status')` is present, render a prominent emerald confirmation banner above the directory/form with `role="status"`.
- **Form Fields (explicit `<label for="...">` positioned above every field—never floating labels):**
  1. **Full Name (`name="name"`):** Required text input, retains `old('name')`.
  2. **Admission Number (`name="admission_number"`):** Required text input (e.g., placeholder `ADM-2026-009`), retains `old('admission_number')`.
  3. **Class (`name="school_class_id"`):** Required `<select>` with `"Select a class"` placeholder option and seeded classes, retains `old('school_class_id')`.
- **Validation & Accessibility:**
  - Every input/select includes visible keyboard focus styling: `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2`.
  - When a field fails validation (`@error('...')`):
    - Apply error border (`border-rose-500 focus-visible:ring-rose-500`)
    - Set `aria-invalid="true"` and `aria-describedby="field-error"`
    - Render the helpful error message **directly beneath the relevant field** (`<p id="field-error" class="mt-1.5 text-sm text-rose-600">`).
- **Clear Primary Action:** Full-width primary submit button (**"Add Student"**) styled `w-full min-h-[44px] rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-sm transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2`.

---

## Section 5: Technical Implementation (Laravel + Tailwind)

- **Tailwind Configuration:**
  - If using **Tailwind CSS v4** (default in newer Laravel starters), configure the approved font family (`Figtree` / `DM Sans`) using `@theme` in `resources/css/app.css` alongside `@import "tailwindcss";` and `@source` directives.
  - If using **Tailwind CSS v3**, configure `content: ['./resources/**/*.blade.php', './resources/**/*.js']` and `theme.extend.fontFamily.sans` in `tailwind.config.js`.
- **Reusable Blade Components (`resources/views/components/`):**
  - `x-card` — Standard white/pastel rounded-2xl container
  - `x-icon-badge` — Circular icon wrapper for summary cards and empty state
  - `x-button` — Primary and secondary button variants with `min-h-[44px]` and `focus-visible` rings
  - `x-form-field` / `x-input` — Label, input/select, `aria-invalid`/`aria-describedby`, and inline `@error` placement
- **Icons:** Inline Heroicons SVGs directly in Blade templates (zero external icon-font or heavy JS icon bundle overhead).
- **Asset Build:** Compile cleanly via `npm run build` (and `npm run dev` during iteration).
