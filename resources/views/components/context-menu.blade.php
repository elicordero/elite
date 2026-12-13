@props([])

@php
    $panelId = 'ui-context-menu-'.\Illuminate\Support\Str::random(8);

    $panelClasses = trim(implode(' ', array_filter([
        (string) config('ui.variants.context-menu.panel', ''),
        $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class');
@endphp

{{-- The trigger area opens the menu at the pointer; the panel is a popover so an
     ancestor's overflow cannot clip it. wire:ignore keeps an open menu intact
     when the server re-renders the trigger area. --}}
<div x-data="uiContextMenu()" {{ $attributes }}>
    <div
        x-ref="area"
        tabindex="0"
        @contextmenu.prevent="openAt($event.clientX, $event.clientY)"
        @keydown="openFromKeyboard($event)"
    >{{ $slot }}</div>

    <div
        id="{{ $panelId }}"
        x-ref="panel"
        popover="manual"
        wire:ignore
        role="menu"
        class="{{ $panelClasses }} hidden"
        style="left: 0; top: 0;"
        @click="onSelect($event)"
    >{{ $menu ?? '' }}</div>
</div>
