@props([
    'schoolClass',
])

@php
    $tone = ($schoolClass->id % 2 === 1)
        ? 'bg-indigo-50 text-indigo-800 border-indigo-200/70'
        : 'bg-sky-50 text-sky-800 border-sky-200/70';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-lg border px-2.5 py-1 text-xs font-medium {$tone}"]) }}>
    {{ $schoolClass->name }}
</span>
