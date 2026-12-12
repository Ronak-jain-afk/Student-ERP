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
