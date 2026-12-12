<x-layout title="School ERP — Student Directory">
    <header class="bg-indigo-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-5 sm:px-6 lg:px-8">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-white sm:text-2xl">
                    School ERP — Student Directory
                </h1>
                <p class="mt-1 text-sm text-indigo-100">
                    Manage and search student enrollment records
                </p>
            </div>

            <a
                href="#add-student-form"
                class="inline-flex min-h-[44px] shrink-0 items-center justify-center gap-1.5 rounded-xl bg-indigo-700 px-3.5 py-2 text-sm font-semibold text-white transition-colors duration-150 hover:bg-indigo-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-indigo-900 md:hidden"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                </svg>
                <span>Add Student</span>
            </a>
        </div>
    </header>

    <main id="main-content" tabindex="-1" class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Real Summary Strip --}}
        <section aria-label="Directory summary" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <x-card variant="indigo" class="flex items-center gap-4 p-4 sm:p-5">
                <x-icon-badge tone="indigo">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 0 0-13.074.003Z" />
                    </svg>
                </x-icon-badge>
                <div>
                    <p class="text-sm font-medium text-slate-600">Total Students</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $totalStudents }}</p>
                </div>
            </x-card>

            <x-card variant="sky" class="flex items-center gap-4 p-4 sm:p-5">
                <x-icon-badge tone="sky">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M10.75 16.82A7.462 7.462 0 0 1 15 15.5c.71 0 1.396.098 2.046.282A.75.75 0 0 0 18 15.06v-11a.75.75 0 0 0-.546-.721A9.006 9.006 0 0 0 15 3a8.963 8.963 0 0 0-4.25 1.065V16.82ZM9.25 4.065A8.963 8.963 0 0 0 5 3c-.85 0-1.673.118-2.454.339A.75.75 0 0 0 2 4.06v11a.75.75 0 0 0 .954.721A7.506 7.506 0 0 1 5 15.5c1.579 0 3.042.487 4.25 1.32V4.065Z" />
                    </svg>
                </x-icon-badge>
                <div>
                    <p class="text-sm font-medium text-slate-600">Classes</p>
                    <p class="text-2xl font-bold text-slate-900">{{ $classes->count() }}</p>
                </div>
            </x-card>

            <x-card variant="emerald" class="flex items-center gap-4 p-4 sm:col-span-2 sm:p-5 lg:col-span-1">
                <x-icon-badge tone="emerald">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                    </svg>
                </x-icon-badge>
                <div>
                    <p class="text-sm font-medium text-slate-600">Showing Results</p>
                    <p class="text-2xl font-bold text-slate-900">
                        {{ $students->count() }}
                        <span class="text-sm font-medium text-slate-600">of {{ $totalStudents }}</span>
                    </p>
                </div>
            </x-card>
        </section>

        {{-- Success Flash Banner --}}
        @if (session('status'))
            <div
                role="status"
                aria-live="polite"
                class="mt-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm"
            >
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                </svg>
                <p class="text-sm font-medium">{{ session('status') }}</p>
            </div>
        @endif

        {{-- Main Workspace Grid --}}
        <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            {{-- Left / Main Column: Search, Filter & Student Directory --}}
            <div class="space-y-5 lg:col-span-8">
                {{-- Unified Search & Class Filter Bar --}}
                <x-card class="p-4 sm:p-5">
                    <search>
                        <form
                            method="GET"
                            action="{{ route('students.index') }}"
                            aria-label="Search and filter student directory"
                            class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end"
                        >
                            <div class="sm:col-span-5">
                                <label for="search" class="block text-sm font-medium text-slate-800">
                                    Search student
                                </label>
                                <input
                                    id="search"
                                    name="search"
                                    type="search"
                                    value="{{ $search }}"
                                    placeholder="Name or admission number..."
                                    autocorrect="off"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    class="mt-1.5 block min-h-[44px] w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-base text-slate-900 placeholder:text-slate-500 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2 sm:text-sm"
                                >
                            </div>

                            <div class="sm:col-span-4">
                                <label for="class_id" class="block text-sm font-medium text-slate-800">
                                    Filter by class
                                </label>
                                <div class="relative mt-1.5">
                                    <select
                                        id="class_id"
                                        name="class_id"
                                        class="min-h-[44px] w-full appearance-none rounded-xl border border-slate-300 bg-white py-2.5 pl-3.5 pr-10 text-base text-slate-900 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2 sm:text-sm"
                                    >
                                        <option value="">All classes</option>
                                        @foreach ($classes as $schoolClass)
                                            <option
                                                value="{{ $schoolClass->id }}"
                                                @selected($classId === $schoolClass->id)
                                            >
                                                {{ $schoolClass->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <svg
                                        class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                        aria-hidden="true"
                                    >
                                        <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-2 sm:col-span-3 sm:flex-nowrap">
                                <x-button type="submit" variant="primary" class="w-full sm:flex-1">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Search</span>
                                </x-button>
                            </div>

                            @if ($hasActiveFilters)
                                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3 sm:col-span-12">
                                    <p class="text-sm text-slate-600">
                                        Active filters:
                                        @if ($search !== '')
                                            <span class="font-medium text-slate-800">Search "{{ $search }}"</span>
                                        @endif
                                        @if ($search !== '' && $selectedClass)
                                            <span class="text-slate-600">and</span>
                                        @endif
                                        @if ($selectedClass)
                                            <span class="font-medium text-slate-800">Class {{ $selectedClass->name }}</span>
                                        @elseif ($classId !== null)
                                            <span class="font-medium text-slate-800">Class #{{ $classId }}</span>
                                        @endif
                                    </p>

                                    <x-button href="{{ route('students.index') }}" variant="secondary" class="px-3.5 py-2">
                                        Reset
                                    </x-button>
                                </div>
                            @endif
                        </form>
                    </search>
                </x-card>

                {{-- Directory Listing --}}
                <section aria-labelledby="directory-heading" class="space-y-3">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 id="directory-heading" class="text-lg font-semibold text-slate-900">
                            Student Directory
                        </h2>
                        <p class="text-sm text-slate-600">
                            Showing {{ $students->count() }} of {{ $totalStudents }} {{ \Illuminate\Support\Str::plural('student', $totalStudents) }}
                        </p>
                    </div>

                    @if ($students->isEmpty())
                        {{-- Empty State --}}
                        <x-card class="p-8 text-center">
                            <x-icon-badge tone="soft-indigo" size="lg" class="mx-auto">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                </svg>
                            </x-icon-badge>

                            <h3 class="mt-4 text-base font-semibold text-slate-900">
                                No matching students found
                            </h3>

                            <p class="mx-auto mt-1.5 max-w-md text-sm text-slate-600">
                                @if ($search !== '' && $selectedClass)
                                    No students matched "{{ $search }}" in {{ $selectedClass->name }}. Try adjusting your search term or selecting a different class.
                                @elseif ($search !== '')
                                    No students matched "{{ $search }}". Try adjusting your search term or clearing the filter.
                                @elseif ($selectedClass)
                                    No students are currently enrolled in {{ $selectedClass->name }}.
                                @else
                                    No student records are currently available. Use the Add Student form to enroll a student.
                                @endif
                            </p>

                            @if ($hasActiveFilters)
                                <div class="mt-5">
                                    <x-button href="{{ route('students.index') }}" variant="primary">
                                        Clear search &amp; filters
                                    </x-button>
                                </div>
                            @endif
                        </x-card>
                    @else
                        {{-- Desktop Table View --}}
                        <x-card class="hidden overflow-hidden md:block">
                            <table class="min-w-full border-collapse text-left">
                                <caption class="sr-only">
                                    Student directory showing student name, admission number, and class
                                </caption>
                                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-600">
                                    <tr>
                                        <th scope="col" class="px-5 py-3.5">Student Name</th>
                                        <th scope="col" class="px-5 py-3.5">Admission Number</th>
                                        <th scope="col" class="px-5 py-3.5">Class</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($students as $student)
                                        <tr class="border-b border-slate-100 transition-colors duration-150 last:border-b-0 hover:bg-slate-50/80">
                                            <th scope="row" class="px-5 py-3.5 text-sm font-semibold text-slate-900">
                                                {{ $student->name }}
                                            </th>
                                            <td class="whitespace-nowrap px-5 py-3.5 font-mono text-sm text-slate-700">
                                                {{ $student->admission_number }}
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-3.5">
                                                <x-class-badge :school-class="$student->schoolClass" />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </x-card>

                        {{-- Mobile Stacked Cards View --}}
                        <ul class="space-y-3 md:hidden" aria-label="Student directory list">
                            @foreach ($students as $student)
                                <li>
                                    <x-card class="p-4">
                                        <div class="flex items-start justify-between gap-3">
                                            <p class="text-base font-semibold text-slate-900">
                                                {{ $student->name }}
                                            </p>
                                            <x-class-badge :school-class="$student->schoolClass" class="shrink-0" />
                                        </div>

                                        <div class="mt-2.5 flex items-center justify-between border-t border-slate-100 pt-2.5">
                                            <span class="text-xs font-medium text-slate-600">Admission Number</span>
                                            <span class="font-mono text-sm text-slate-800">{{ $student->admission_number }}</span>
                                        </div>
                                    </x-card>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>

            {{-- Right / Side Column: Add Student Form --}}
            <aside class="lg:sticky lg:top-6 lg:col-span-4">
                <section id="add-student-form" aria-labelledby="add-student-heading">
                    <x-card class="p-5 sm:p-6">
                        <h2 id="add-student-heading" class="text-lg font-semibold text-slate-900">
                            Add Student
                        </h2>
                        <p class="mt-1 text-sm text-slate-600">
                            Register a new student to the directory.
                        </p>

                        <form
                            method="POST"
                            action="{{ route('students.store') }}"
                            aria-labelledby="add-student-heading"
                            novalidate
                            class="mt-5 space-y-4"
                        >
                            @csrf

                            <x-form-field
                                id="student_name"
                                name="name"
                                label="Full Name"
                                type="text"
                                :value="old('name')"
                                placeholder="e.g., Priya Nair"
                                autocomplete="name"
                                :required="true"
                            />

                            <x-form-field
                                id="admission_number"
                                name="admission_number"
                                label="Admission Number"
                                type="text"
                                :value="old('admission_number')"
                                placeholder="e.g., ADM-2026-009"
                                autocorrect="off"
                                autocapitalize="characters"
                                spellcheck="false"
                                :required="true"
                            />

                            <x-form-field
                                id="school_class_id"
                                name="school_class_id"
                                label="Class"
                                type="select"
                                :required="true"
                            >
                                <option value="">Select a class</option>
                                @foreach ($classes as $schoolClass)
                                    <option
                                        value="{{ $schoolClass->id }}"
                                        @selected((string) old('school_class_id') === (string) $schoolClass->id)
                                    >
                                        {{ $schoolClass->name }}
                                    </option>
                                @endforeach
                            </x-form-field>

                            <div class="pt-1">
                                <x-button type="submit" variant="primary" class="w-full">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                                    </svg>
                                    <span>Add Student</span>
                                </x-button>
                            </div>
                        </form>
                    </x-card>
                </section>
            </aside>
        </div>
    </main>
</x-layout>
