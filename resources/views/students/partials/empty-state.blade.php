<x-card class="p-8 text-center">
    <x-icon-badge tone="soft-indigo" size="lg" class="mx-auto">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
    </x-icon-badge>

    <h3 class="mt-4 text-base font-semibold text-slate-900">
        No matching students found
    </h3>

    <p class="mx-auto mt-1.5 max-w-md break-words text-sm text-slate-600">
        @if ($search !== '' && $selectedClass)
            No students matched "<span class="break-all">{{ $search }}</span>" in {{ $selectedClass->name }}. Try adjusting your search term or selecting a different class.
        @elseif ($search !== '' && $classId !== null)
            No students matched "<span class="break-all">{{ $search }}</span>" for class filter #{{ $classId }}. Try resetting the filters.
        @elseif ($search !== '')
            No students matched "<span class="break-all">{{ $search }}</span>". Try adjusting your search term or clearing the filter.
        @elseif ($selectedClass)
            No students are currently enrolled in {{ $selectedClass->name }}.
        @elseif ($classId !== null)
            The selected class filter (#{{ $classId }}) does not match any existing class. Clear filters to view all students.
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
