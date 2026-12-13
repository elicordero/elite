@props([
    'label' => null,
    'value' => null,
    'checked' => false,
    'indeterminate' => false,
    'disabled' => false,
])

@aware([
    'name' => null,
    'invalid' => null,
    'required' => false,
    'description' => null,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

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
        'checkbox',
        null,
        null,
        is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $attributes = $attributes->except('class')->merge(array_filter([
        'id' => $id,
        'name' => $control,
        'value' => $value,
    ], fn ($attribute) => $attribute !== null))->class($classes);

    if ($checked) {
        $attributes = $attributes->merge(['checked' => true]);
    }

    if ($disabled) {
        $attributes = $attributes->merge(['disabled' => true]);
    }

    if ($isRequired) {
        $attributes = $attributes->merge(['required' => true]);
    }
@endphp

<input
    type="checkbox"
    {{ $attributes }}
    @if ($indeterminate) aria-checked="mixed" x-init="$el.indeterminate = true" @endif
    @if ($isInvalid) aria-invalid="true" @endif
    @if ($isRequired) aria-required="true" @endif
    @if ($describedBy !== []) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
>

@if ($label !== null)
    <label for="{{ $id }}" class="ui-checkbox-label ml-2 align-middle text-sm font-medium text-ui-foreground">
        <span>{{ $label }}</span>

        @if ($isRequired)
            <span class="ui-field-required ml-1 text-xs font-normal text-ui-destructive">{{ __('ui::messages.required') }}</span>
        @endif
    </label>
@endif

@if ($ownDescription !== null)
    <p id="{{ $id }}-description" class="ui-field-description mt-1 text-sm text-ui-muted-foreground">{{ $ownDescription }}</p>
@endif
