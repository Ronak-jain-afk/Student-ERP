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
