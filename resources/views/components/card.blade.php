@props([
    'variant' => 'default',
])

@php
    $variants = [
        'default' => 'bg-white border-slate-200/80',
        'indigo' => 'bg-indigo-50 border-indigo-100',
        'sky' => 'bg-sky-50 border-sky-100',
        'emerald' => 'bg-emerald-50 border-emerald-100',
    ];

    $variantClasses = $variants[$variant] ?? $variants['default'];
@endphp

<div {{ $attributes->merge(['class' => "rounded-2xl border shadow-sm {$variantClasses}"]) }}>
    {{ $slot }}
</div>
