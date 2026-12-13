@props([
    'disabled' => false,
    'href' => null,
    'icon' => null,
])

@php
    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.context-menu.item', ''),
        $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class')->class($classes)->merge([
        'role' => 'menuitem',
        'tabindex' => '-1',
    ]);

    if ($disabled) {
        $attributes = $attributes->merge(['aria-disabled' => 'true']);
    }

    if ($href !== null && ! $disabled) {
        $attributes = $attributes->merge(['href' => $href]);
    }
@endphp

@if ($href !== null)
    <a {{ $attributes }}>@if ($icon !== null)<span aria-hidden="true" class="shrink-0"><ui:icon :name="$icon" /></span>@endif<span>{{ $slot }}</span></a>
@else
    <button type="button" {{ $attributes }}>@if ($icon !== null)<span aria-hidden="true" class="shrink-0"><ui:icon :name="$icon" /></span>@endif<span>{{ $slot }}</span></button>
@endif
