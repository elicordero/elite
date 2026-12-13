@props([
    'for' => null,
    'badge' => null,
    'required' => false,
])

@php
    $caller = $attributes->get('class');
    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'label', null, null, is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $attributes = $attributes->except('class')->class($classes);

    $trailing = $__laravel_slots['trailing'] ?? null;
@endphp

<label @if ($for !== null) for="{{ $for }}" @endif {{ $attributes }}>
    <span>{{ $slot }}</span>

    @if ($badge !== null)
        <span class="ui-label-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
    @elseif ($required)
        <span class="ui-label-required text-xs font-normal text-ui-destructive">{{ __('ui::messages.required') }}</span>
    @endif

    @isset($trailing){{ $trailing }}@endisset
</label>
