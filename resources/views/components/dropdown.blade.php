@props([
    'position' => 'bottom',
    'align' => 'start',
])

@php
    $panelId = 'ui-menu-'.\Illuminate\Support\Str::random(8);

    $positions = (array) config('ui.variants.dropdown.positions', []);
    $aligns = (array) config('ui.variants.dropdown.aligns', []);

    $panelClasses = trim(implode(' ', array_filter([
        config('ui.variants.dropdown.panel', ''),
        $positions[$position] ?? '',
        $aligns[$align] ?? '',
    ], fn ($class) => $class !== '')));

    $caller = $attributes->get('class');
    $wrapperClasses = trim(implode(' ', array_filter([
        config('ui.variants.dropdown.wrapper', ''),
        is_string($caller) ? $caller : '',
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class')->class($wrapperClasses);

    // The stylesheet owns the timing. A panel grows from the edge next to its
    // trigger, so the slide comes from the opposite side of the placement.
    $direction = match ($position) {
        'top' => 'bottom',
        'left' => 'right',
        'right' => 'left',
        default => 'top',
    };
@endphp

<div
    x-data="uiMenu({{ \Illuminate\Support\Js::from(['position' => $position, 'panelId' => $panelId]) }})"
    {{ $attributes }}
>
    {{-- Rendered as-is: use <ui:dropdown.trigger> for the menu button. --}}
    {{ $trigger ?? '' }}

    {{-- Hidden until the runtime opens it; without Livewire the menu stays closed. --}}
    <div
        id="{{ $panelId }}"
        x-ref="panel"
        role="menu"
        x-show="open"
        x-transition:enter="ui-slide-in-{{ $direction }} motion-reduce:transition-none motion-reduce:animate-none"
        x-transition:leave="ui-slide-out-{{ $direction }} motion-reduce:transition-none motion-reduce:animate-none"
        @click="select($event)"
        class="{{ $panelClasses }}"
        style="display: none;"
    >{{ $slot }}</div>
</div>
