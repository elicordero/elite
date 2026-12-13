@props([
    'date',
    'day',
    'selected' => false,
    'today' => false,
    'disabled' => false,
    'focused' => false,
])

@php
    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.calendar.day', ''),
        $selected ? (string) config('ui.variants.calendar.day-selected', '') : '',
        $today ? (string) config('ui.variants.calendar.day-today', '') : '',
        $disabled ? (string) config('ui.variants.calendar.day-disabled', '') : '',
    ], fn ($class) => $class !== '')));
@endphp

<td>
    <button
        type="button"
        data-date="{{ $date }}"
        class="{{ $classes }}"
        @if ($selected) aria-selected="true" @endif
        @if ($disabled) aria-disabled="true" @endif
        tabindex="{{ $focused ? 0 : -1 }}"
    >{{ $day }}</button>
</td>
