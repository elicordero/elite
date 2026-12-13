@props([])

@php
    $classes = trim(implode(' ', array_filter([
        config('ui.variants.dropdown.separator', ''),
        $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class')->class($classes);
@endphp

<div role="separator" {{ $attributes }}></div>
