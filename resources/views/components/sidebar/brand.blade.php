@props([
    'href' => null,
])

@php
    $classes = trim(implode(' ', array_filter([
        'flex items-center gap-2 px-2 py-1 text-sm font-semibold text-ui-foreground',
        $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class')->class($classes);

    if ($href !== null) {
        $attributes = $attributes->merge(['href' => $href]);
    }
@endphp

@if ($href !== null)
    <a {{ $attributes }}>{{ $slot }}</a>
@else
    <span {{ $attributes }}>{{ $slot }}</span>
@endif
