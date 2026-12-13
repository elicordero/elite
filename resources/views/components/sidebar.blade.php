@props([
    'collapsible' => false,
    'sticky' => false,
    'breakpoint' => 1024,
])

@php
    $mode = match (true) {
        $collapsible === 'mobile' => 'mobile',
        $collapsible === true, $collapsible === 'true', $collapsible === 1, $collapsible === '1' => 'true',
        default => null,
    };

    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.sidebar.base', ''),
        $sticky ? 'sticky top-0 self-start' : '',
        $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class')->class($classes);
@endphp

{{-- A layout region, never an overlay: no dialog role, no focus trap, no scroll lock. --}}
<aside
    @if ($mode !== null)
        x-data="uiSidebar({{ \Illuminate\Support\Js::from(['collapsible' => $mode, 'breakpoint' => (int) $breakpoint]) }})"
        x-bind:class="collapsed ? '{{ config('ui.variants.sidebar.collapsed', '') }}' : ''"
        data-collapsible="{{ $mode }}"
        data-breakpoint="{{ (int) $breakpoint }}"
    @endif
    {{ $attributes }}
>{{ $slot }}</aside>
