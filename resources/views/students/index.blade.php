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
        @include('students.partials.summary-cards')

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

        <div class="mt-6 grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
            <div class="space-y-5 lg:col-span-8">
                @include('students.partials.filter-bar')

                <section aria-labelledby="directory-heading" class="space-y-3">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 id="directory-heading" class="text-lg font-semibold text-slate-900">
                            Student Directory
                        </h2>
                        <p class="text-sm text-slate-600">
                            @if ($students->hasPages() && $students->isNotEmpty())
                                @if ($hasActiveFilters)
                                    Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} matching ({{ $totalStudents }} total)
                                @else
                                    Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $totalStudents }} {{ \Illuminate\Support\Str::plural('student', $totalStudents) }}
                                @endif
                            @else
                                Showing {{ $students->total() }} of {{ $totalStudents }} {{ \Illuminate\Support\Str::plural('student', $totalStudents) }}
                            @endif
                        </p>
                    </div>

                    @if ($students->isEmpty())
                        @include('students.partials.empty-state')
                    @else
                        @include('students.partials.directory-table')
                        @include('students.partials.directory-mobile-list')
                    @endif

                    @if ($students->hasPages())
                        <div class="pt-2">
                            {{ $students->links('components.pagination') }}
                        </div>
                    @endif
                </section>
            </div>

            <aside class="lg:sticky lg:top-6 lg:col-span-4">
                @include('students.partials.add-student-form')
            </aside>
        </div>
    </main>
</x-layout>
