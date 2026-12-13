@props([
    'placeholder' => null,
    'listboxId' => null,
])

@php
    $placeholder ??= __('ui::messages.search');

    $caller = $attributes->get('class');
    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.command.input', ''),
        is_string($caller) && $caller !== '' ? $caller : '',
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class');
@endphp

<input
    x-ref="input"
    type="text"
    role="combobox"
    autocomplete="off"
    placeholder="{{ $placeholder }}"
    aria-expanded="true"
    x-bind:aria-expanded="open ? 'true' : 'false'"
    @if ($listboxId !== null) aria-controls="{{ $listboxId }}" @endif
    x-bind:aria-activedescendant="active"
    aria-autocomplete="list"
    @input="query = $event.target.value; filter()"
    @keydown="onKeydown($event)"
    {{ $attributes->class($classes) }}
>
