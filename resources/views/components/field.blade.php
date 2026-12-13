@props([
    'variant' => 'block',
    'label' => null,
    'description' => null,
    'badge' => null,
    'required' => false,
    'name' => null,
])

@php
    $id = $attributes->get('id') ?? $name ?? null;
    $inline = $variant === 'inline';
@endphp

<div {{ $attributes->except('id')->class($inline
    ? 'ui-field flex items-center gap-3'
    : 'ui-field flex flex-col gap-1.5') }}>
    @if ($label !== null)
        <label for="{{ $id }}" class="ui-field-label flex items-center gap-1.5 text-sm font-medium text-ui-foreground">
            <span>{{ $label }}</span>

            @if ($badge !== null)
                <span class="ui-field-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
            @endif

            @if ($required)
                <span class="ui-field-required text-xs font-normal text-ui-destructive">{{ __('ui::messages.required') }}</span>
            @endif
        </label>
    @endif

    @if ($description !== null)
        <p id="{{ $id }}-description" class="ui-field-description text-sm text-ui-muted-foreground">{{ $description }}</p>
    @endif

    {{ $slot }}
</div>
