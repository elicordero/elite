@props([
    'type' => 'text',
    'size' => null,
    'placeholder' => null,
    'label' => null,
    'description' => null,
    'badge' => null,
    'invalid' => null,
    'disabled' => false,
    'readonly' => false,
    'name' => null,
])

@aware([
    'name' => $name,
    'invalid' => $invalid,
    'required' => false,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

    $id = $attributes->get('id') ?? $name;
    $isInvalid = $invalid ?? ($name !== null && $errors->has($name));
    $isRequired = (bool) $required;

    $hasDescription = $description !== null
        || $__env->getConsumableComponentData('description') !== null;

    $describedBy = [];

    if ($hasDescription && $id !== null) {
        $describedBy[] = $id.'-description';
    }

    if ($isInvalid && $name !== null) {
        $describedBy[] = $name.'-error';
    }

    $caller = $attributes->get('class');
    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'input', null, $size, is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $attributes = $attributes->except('class')->class($classes)->merge(array_filter([
        'type' => $type,
        'name' => $name,
        'id' => $id,
        'placeholder' => $placeholder,
        'disabled' => $disabled ?: null,
        'readonly' => $readonly ?: null,
        'aria-invalid' => $isInvalid ? 'true' : null,
        'aria-required' => $isRequired ? 'true' : null,
        'aria-describedby' => $describedBy === [] ? null : implode(' ', $describedBy),
    ], fn ($value) => $value !== null));

    $shorthand = $label !== null || $description !== null || $badge !== null;
    $trailing = $__laravel_slots['icon:trailing'] ?? null;
@endphp

@if (! $shorthand)
    <input {{ $attributes }}>
@else
    <div class="ui-input-field flex flex-col gap-1.5">
        @if ($label !== null)
            <label @if ($id !== null) for="{{ $id }}" @endif class="ui-field-label flex items-center gap-1.5 text-sm font-medium text-ui-foreground">
                <span>{{ $label }}</span>

                @if ($badge !== null)
                    <span class="ui-field-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
                @endif
            </label>
        @elseif ($badge !== null)
            <span class="ui-field-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
        @endif

        @if ($description !== null)
            <p @if ($id !== null) id="{{ $id }}-description" @endif class="ui-field-description text-sm text-ui-muted-foreground">{{ $description }}</p>
        @endif

        <div class="ui-input-control flex items-center gap-2">
            @isset($icon)
                <span class="ui-input-icon shrink-0 text-ui-muted-foreground">{{ $icon }}</span>
            @endisset

            <input {{ $attributes }}>

            @isset($trailing)
                <span class="ui-input-icon shrink-0 text-ui-muted-foreground">{{ $trailing }}</span>
            @endisset
        </div>
    </div>
@endif
