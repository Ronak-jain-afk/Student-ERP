@php
    $oldClassId = old('school_class_id');
@endphp

<section id="add-student-form" tabindex="-1" aria-labelledby="add-student-heading">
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
                        @selected(is_scalar($oldClassId) && (string) $oldClassId === (string) $schoolClass->id)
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
