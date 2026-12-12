@props([
    'id',
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'autocomplete' => null,
])

@php
    $hasError = $errors->has($name);
    $errorId = $id . '-error';
    $stringValue = is_scalar($value) ? (string) $value : '';

    $callerDescribedBy = $attributes->get('aria-describedby');
    $describedBy = collect([$callerDescribedBy, $hasError ? $errorId : null])
        ->filter(fn ($item) => is_string($item) && $item !== '')
        ->implode(' ');

    $controlAttributes = $attributes->except('aria-describedby');

    $baseControlClasses = 'mt-1.5 block w-full min-h-[44px] rounded-xl border px-3.5 py-2.5 text-base sm:text-sm placeholder:text-slate-500 transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';
    $selectControlClasses = 'w-full min-h-[44px] appearance-none rounded-xl border py-2.5 pl-3.5 pr-10 text-base sm:text-sm transition-colors duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';

    $stateClasses = $hasError
        ? 'border-rose-500 bg-rose-50/40 text-rose-900 focus-visible:ring-rose-500'
        : 'border-slate-300 bg-white text-slate-900 focus-visible:ring-indigo-600';
@endphp

<div>
    <label for="{{ $id }}" class="block text-sm font-medium text-slate-800">
        {{ $label }}
        @if ($required)
            <span class="text-rose-600" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'select')
        <div class="relative mt-1.5">
            <select
                id="{{ $id }}"
                name="{{ $name }}"
                @if ($required) required @endif
                @if ($hasError) aria-invalid="true" @endif
                @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
                {{ $controlAttributes->merge(['class' => "{$selectControlClasses} {$stateClasses}"]) }}
            >
                {{ $slot }}
            </select>
            <svg
                class="pointer-events-none absolute right-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"
                viewBox="0 0 20 20"
                fill="currentColor"
                aria-hidden="true"
            >
                <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
            </svg>
        </div>
    @else
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $stringValue }}"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $controlAttributes->merge(['class' => "{$baseControlClasses} {$stateClasses}"]) }}
        >
    @endif

    @error($name)
        <p id="{{ $errorId }}" class="mt-1.5 flex items-start gap-1.5 text-sm text-rose-600">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
            </svg>
            <span>{{ $message }}</span>
        </p>
    @enderror
</div>
