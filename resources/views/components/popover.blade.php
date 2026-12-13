@props([
    'position' => 'bottom',
    'align' => 'start',
    'gap' => null,
    'dismissible' => true,
])

@php
    $panelId = 'ui-popover-'.\Illuminate\Support\Str::random(8);

    $panel = (string) config('ui.variants.popover.panel', '');

    $placement = trim(implode(' ', array_filter([
        (string) config('ui.variants.popover.positions.'.$position, ''),
        (string) config('ui.variants.popover.aligns.'.$align, ''),
    ])));

    $panel = trim($panel.' '.$placement);

    // The gap overrides the configured offset in the direction the panel faces.
    $edge = match ($position) {
        'top' => 'bottom',
        'left' => 'right',
        'right' => 'left',
        default => 'top',
    };

    $style = implode('; ', array_filter([
        'display: none',
        $gap !== null ? 'margin-'.$edge.': '.(int) $gap.'px' : null,
    ]));

    $caller = $attributes->get('class');
    $wrapper = 'relative inline-block';

    if (is_string($caller) && $caller !== '') {
        $wrapper .= ' '.$caller;
    }

    $attributes = $attributes->except('class')->class($wrapper);
@endphp

<div x-data="uiPopover({{ \Illuminate\Support\Js::from(['dismissible' => (bool) $dismissible, 'panelId' => $panelId]) }})" {{ $attributes }}>
    {{-- Rendered as-is: use <ui:popover.trigger> for the toggle button. --}}
    {{ $trigger ?? '' }}

    <div id="{{ $panelId }}" class="{{ $panel }}" style="{{ $style }}" x-show="open">{{ $slot }}</div>
</div>
