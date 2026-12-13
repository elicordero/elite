@props([
    'value' => null,
    'min' => null,
    'max' => null,
    'unavailable' => [],
    'placeholder' => null,
    'label' => null,
    'description' => null,
    'name' => null,
    'size' => 'base',
])

@php
    // Date-only value; the input is read-only, so this is the only path in.
    $value = $value !== null && $value !== ''
        ? ($value instanceof \DateTimeInterface ? $value->format('Y-m-d') : (string) $value)
        : \Illuminate\Support\Carbon::today()->toDateString();

    $id = $attributes->get('id') ?? 'ui-date-picker-'.\Illuminate\Support\Str::random(8);

    $caller = $attributes->get('class');

    $wrapperClasses = trim(implode(' ', array_filter([
        'ui-date-picker relative inline-block',
        is_string($caller) ? $caller : '',
    ], fn ($class) => $class !== '')));

    $inputClasses = (string) config('ui.variants.date-picker.input', '');
    $triggerClasses = (string) config('ui.variants.date-picker.trigger', '');
@endphp

<div {{ $attributes->except(['id', 'class'])->class($wrapperClasses) }}>
    @if ($label !== null)
        <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-ui-foreground">{{ $label }}</label>
    @endif

    @if ($description !== null)
        <p id="{{ $id }}-description" class="mb-1 text-sm text-ui-muted-foreground">{{ $description }}</p>
    @endif

    <ui:popover align="start">
        <x-slot:trigger>
            <div class="flex items-center gap-2">
                <input
                    id="{{ $id }}"
                    x-ref="datePickerInput"
                    type="text"
                    readonly
                    value="{{ $value }}"
                    @if ($placeholder !== null) placeholder="{{ $placeholder }}" @endif
                    @if ($name !== null) name="{{ $name }}" @endif
                    @if ($description !== null) aria-describedby="{{ $id }}-description" @endif
                    class="{{ $inputClasses }}"
                >

                <ui:popover.trigger size="{{ $size }}" class="{{ $triggerClasses }}" aria-label="Choose a date">
                    <ui:icon name="calendar" size="sm" />
                </ui:popover.trigger>
            </div>
        </x-slot:trigger>

        {{-- Selecting a day updates the input and dismisses the popover. --}}
        <div x-on:ui-calendar-select="$refs.datePickerInput.value = $event.detail.date; $refs.datePickerInput.dispatchEvent(new Event('input', { bubbles: true })); close()">
            <ui:calendar
                :value="$value"
                :min="$min"
                :max="$max"
                :unavailable="$unavailable"
                :navigation="false"
            />
        </div>
    </ui:popover>
</div>
