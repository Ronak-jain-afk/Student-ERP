@props([
    'tone' => 'indigo',
    'size' => 'md',
])

@php
    $tones = [
        'indigo' => 'bg-indigo-600 text-white',
        'sky' => 'bg-sky-600 text-white',
        'emerald' => 'bg-emerald-600 text-white',
        'soft-indigo' => 'bg-indigo-50 text-indigo-600',
    ];

    $sizes = [
        'md' => 'w-10 h-10',
        'lg' => 'w-12 h-12',
    ];

    $toneClasses = $tones[$tone] ?? $tones['indigo'];
    $sizeClasses = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => "{$sizeClasses} rounded-full flex items-center justify-center shrink-0 {$toneClasses}"]) }}>
    {{ $slot }}
</div>
