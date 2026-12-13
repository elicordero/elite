@props([
    'variant' => null,
    'size' => null,
])

@php
    $caller = $attributes->get('class');
    $extra = is_string($caller) && $caller !== '' ? [$caller] : [];

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes('card', $variant, $size, $extra));

    $attributes = $attributes->except('class')->class($classes);
@endphp

<div {{ $attributes }}>
    @isset($header)
        {{ $header }}
    @endisset

    {{ $slot }}

    @isset($footer)
        {{ $footer }}
    @endisset
</div>
