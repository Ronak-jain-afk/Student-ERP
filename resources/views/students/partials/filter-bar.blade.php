<x-card class="p-4 sm:p-5">
    <search aria-label="Search and filter student directory">
        <form
            method="GET"
            action="{{ route('students.index') }}"
            class="grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end"
        >
            <div class="sm:col-span-5">
                <x-form-field
                    id="search"
                    name="search"
                    label="Search student"
                    type="search"
                    :value="$search"
                    placeholder="Name or admission number..."
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                />
            </div>

            <div class="sm:col-span-4">
                <x-form-field
                    id="class_id"
                    name="class_id"
                    label="Filter by class"
                    type="select"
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
                    @if ($classId !== null && $selectedClass === null)
                        <option value="{{ $classId }}" selected>
                            Unknown class (#{{ $classId }})
                        </option>
                    @endif
                </x-form-field>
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
                    <p class="min-w-0 break-words text-sm text-slate-600">
                        Active filters:
                        @if ($search !== '')
                            <span class="break-all font-medium text-slate-800">Search "{{ $search }}"</span>
                        @endif
                        @if ($search !== '' && $classId !== null)
                            <span class="text-slate-600">and</span>
                        @endif
                        @if ($selectedClass)
                            <span class="font-medium text-slate-800">Class {{ $selectedClass->name }}</span>
                        @elseif ($classId !== null)
                            <span class="font-medium text-slate-800">Unknown class (#{{ $classId }})</span>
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
