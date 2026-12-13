@props([
    'variant' => 'outline',
    'size' => 'base',
])

@php
    $caller = $attributes->get('class');

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'button',
        $variant,
        $size,
        is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $attributes = $attributes->except('class')->class($classes);
@endphp

<button
    type="button"
    x-ref="trigger"
    aria-haspopup="menu"
    aria-expanded="false"
    x-bind:aria-expanded="open ? 'true' : 'false'"
    x-bind:aria-controls="panelId"
    @click="toggle()"
    {{ $attributes }}
>{{ $slot }}</button>
