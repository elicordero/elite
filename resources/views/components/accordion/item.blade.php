@props([
    'heading' => null,
    'expanded' => false,
    'disabled' => false,
])

@aware([
    'exclusive' => false,
    'group' => 'ui-accordion',
])

@php
    $caller = $attributes->get('class');

    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.accordion.item', ''),
        is_string($caller) ? $caller : '',
    ])));

    $summary = trim(implode(' ', array_filter([
        (string) config('ui.variants.accordion.summary', ''),
        $disabled ? 'pointer-events-none opacity-50' : '',
    ])));
@endphp

<details
    data-ui-disclosure
    @if ($exclusive) name="{{ $group }}" @endif
    @if ($expanded && ! $disabled) open @endif
    {{ $attributes->except('class')->class($classes) }}
>
    <summary
        @if ($disabled) aria-disabled="true" tabindex="-1" @endif
        class="{{ $summary }}"
    >
        <span class="ui-accordion-heading">{{ $heading }}</span>
    </summary>

    <div class="{{ (string) config('ui.variants.accordion.content', '') }}">{{ $slot }}</div>
</details>
