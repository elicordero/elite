@props([
    'variant' => 'native',
    'size' => null,
    'label' => null,
    'badge' => null,
    'placeholder' => null,
    'multiple' => false,
    'disabled' => false,
])

@aware([
    'name' => null,
    'invalid' => null,
    'required' => false,
    'description' => null,
])

@php
    $allowedVariants = ['native'];

    if (! in_array($variant, $allowedVariants, true)) {
        throw new \InvalidArgumentException(sprintf(
            'UI component [select] does not support variant [%s]. Allowed variant: %s.',
            $variant,
            implode(', ', $allowedVariants),
        ));
    }

    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

    $liveTarget = null;

    foreach ($attributes->getAttributes() as $key => $value) {
        if (! str_starts_with($key, 'wire:model') || ! is_string($value) || $value === '') {
            continue;
        }

        if (preg_match('/\.(live|blur|change)(\.|$)/', $key) === 1) {
            $liveTarget = $value;

            break;
        }
    }

    $control = $attributes->get('name') ?? $name;
    $ownDescription = $attributes->get('description');
    $description = $ownDescription ?? $description;

    $explicitInvalid = $attributes->get('invalid');
    $attributes = $attributes->except(['invalid', 'description']);

    $id = $attributes->get('id') ?? $control;
    $isInvalid = $explicitInvalid ?? $invalid ?? ($control !== null && $errors->has($control));
    $isRequired = $required || (bool) $attributes->get('required');

    $describedBy = [];

    if ($description !== null && $id !== null) {
        $describedBy[] = $id.'-description';
    }

    if ($isInvalid && $control !== null) {
        $describedBy[] = $control.'-error';
    }

    $caller = $attributes->get('class');
    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'select',
        null,
        $size,
        is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $attributes = $attributes->except('class')->merge(array_filter([
        'id' => $id,
        'name' => $control,
    ], fn ($value) => $value !== null))->class($classes);

    if ($multiple) {
        $attributes = $attributes->merge(['multiple' => true]);
    }

    if ($disabled) {
        $attributes = $attributes->merge(['disabled' => true]);
    }

    if ($isRequired) {
        $attributes = $attributes->merge(['required' => true]);
    }

    $hasLabel = $label !== null || $badge !== null;
    $wrapped = $hasLabel || $ownDescription !== null;
@endphp

@if ($wrapped)
    <div class="ui-select-field flex flex-col gap-1.5">
@endif

@if ($hasLabel)
    <label for="{{ $id }}" class="ui-field-label flex items-center gap-1.5 text-sm font-medium text-ui-foreground">
        <span>{{ $label }}</span>

        @if ($badge !== null)
            <span class="ui-field-badge rounded-[var(--ui-radius-sm)] bg-ui-secondary px-1.5 text-xs font-normal text-ui-secondary-foreground">{{ $badge }}</span>
        @endif

        @if ($isRequired)
            <span class="ui-field-required text-xs font-normal text-ui-destructive">{{ __('ui::messages.required') }}</span>
        @endif
    </label>
@endif

@if ($ownDescription !== null)
    <p id="{{ $id }}-description" class="ui-field-description text-sm text-ui-muted-foreground">{{ $ownDescription }}</p>
@endif

@if ($liveTarget !== null)
    <span class="relative inline-flex w-full items-center">
@endif

<select
    {{ $attributes }}
    @if ($isInvalid) aria-invalid="true" @endif
    @if ($isRequired) aria-required="true" @endif
    @if ($describedBy !== []) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
>    @if ($placeholder !== null)
        <option value="" disabled>{{ $placeholder }}</option>
    @endif

    {{ $slot }}
</select>

@if ($liveTarget !== null)
        <ui:field.loading target="{{ $liveTarget }}" class="absolute right-8 top-1/2 -translate-y-1/2" />
    </span>
@endif

@if ($wrapped)
    </div>
@endif