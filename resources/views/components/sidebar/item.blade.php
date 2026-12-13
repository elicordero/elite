@props([
    'href' => null,
    'active' => false,
    'icon' => null,
])

@php
    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.sidebar.item', ''),
        $active ? (string) config('ui.variants.sidebar.item-active', '') : '',
        $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class')->class($classes);

    if ($active) {
        $attributes = $attributes->merge(['aria-current' => 'page']);
    }

    if ($href !== null) {
        $attributes = $attributes->merge(['href' => $href]);
    }
@endphp

<li>
    @if ($href !== null)
        <a {{ $attributes }}>@if ($icon !== null)<span aria-hidden="true" class="shrink-0"><ui:icon :name="$icon" /></span>@endif<span>{{ $slot }}</span></a>
    @else
        <span {{ $attributes }}>@if ($icon !== null)<span aria-hidden="true" class="shrink-0"><ui:icon :name="$icon" /></span>@endif<span>{{ $slot }}</span></span>
    @endif
</li>
