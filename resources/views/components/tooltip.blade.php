@props([
    'content' => null,
    'position' => 'top',
    'align' => 'center',
    'gap' => null,
    'delay' => 300,
    'disabled' => false,
])

@php
    $id = 'ui-tooltip-'.\Illuminate\Support\Str::random(8);

    $panel = (string) config('ui.variants.tooltip.panel', '');

    $placement = trim(implode(' ', array_filter([
        (string) config('ui.variants.tooltip.positions.'.$position, ''),
        (string) config('ui.variants.tooltip.aligns.'.$align, ''),
    ])));

    $panel = trim($panel.' '.$placement);

    // The gap overrides the configured offset in the direction the panel faces.
    $edge = match ($position) {
        'bottom' => 'top',
        'left' => 'right',
        'right' => 'left',
        default => 'bottom',
    };

    $style = implode('; ', array_filter([
        'display: none',
        $gap !== null ? 'margin-'.$edge.': '.(int) $gap.'px' : null,
    ]));

    $caller = $attributes->get('class');
    $wrapper = 'relative inline-flex';

    if (is_string($caller) && $caller !== '') {
        $wrapper .= ' '.$caller;
    }

    $attributes = $attributes->except('class')->class($wrapper);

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
    @if (! $disabled)
        x-data="uiTooltip({ delay: {{ (int) $delay }} })"
        x-on:mouseenter="show()"
        x-on:mouseleave="hide()"
        x-on:focusin="show()"
        x-on:focusout="hide()"
    @endif
    {{ $attributes }}
>
    <span @if (! $disabled) aria-describedby="{{ $id }}" @endif class="inline-flex">{{ $slot }}</span>

    @if (! $disabled)
        <span id="{{ $id }}" role="tooltip" class="{{ $panel }}" style="{{ $style }}" x-show="open" x-transition:enter="ui-slide-in-{{ $direction }} motion-reduce:transition-none motion-reduce:animate-none" x-transition:leave="ui-slide-out-{{ $direction }} motion-reduce:transition-none motion-reduce:animate-none">{{ $content }}</span>
    @endif
</div>
