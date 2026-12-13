@props([
    'rows' => 4,
    'resize' => 'vertical',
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

    $resizeClass = match ($resize) {
        'horizontal' => 'resize-x',
        'both' => 'resize',
        'none' => 'resize-none',
        default => 'resize-y',
    };

    $caller = $attributes->get('class');
    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'textarea', null, null, array_values(array_filter([
            $resizeClass,
            is_string($caller) && $caller !== '' ? $caller : null,
        ])),
    ));

    $attributes = $attributes->except('class')->class($classes)->merge(array_filter([
        'name' => $name,
        'id' => $id,
        'rows' => $rows,
        'disabled' => $disabled ?: null,
        'readonly' => $readonly ?: null,
        'aria-invalid' => $isInvalid ? 'true' : null,
        'aria-required' => $isRequired ? 'true' : null,
        'aria-describedby' => $describedBy === [] ? null : implode(' ', $describedBy),
    ], fn ($value) => $value !== null));

    $shorthand = $label !== null || $description !== null || $badge !== null;
@endphp

@if (! $shorthand)
    <textarea {{ $attributes }}>{{ $slot }}</textarea>
@else
    <div class="ui-textarea-field flex flex-col gap-1.5">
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

        <div class="ui-textarea-control flex items-center">
            <textarea {{ $attributes }}>{{ $slot }}</textarea>
        </div>
    </div>
@endif
