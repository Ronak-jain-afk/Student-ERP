<x-card class="hidden overflow-hidden md:block">
    <div class="overflow-x-auto">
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
                            <div class="max-w-xs break-words">{{ $student->name }}</div>
                        </th>
                        <td class="px-5 py-3.5 font-mono text-sm text-slate-700">
                            <div class="max-w-[14rem] break-all">{{ $student->admission_number }}</div>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5">
                            <x-class-badge :school-class="$student->schoolClass" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-card>
