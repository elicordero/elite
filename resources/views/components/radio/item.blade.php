@props([
    'value' => null,
    'label' => null,
    'description' => null,
    'disabled' => false,
    'icon' => null,
])

@aware([
    'name' => null,
    'invalid' => null,
    'required' => false,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

    $control = $attributes->get('name') ?? $name;
    $explicitInvalid = $attributes->get('invalid');
    $attributes = $attributes->except('invalid');

    $id = $attributes->get('id') ?? ($control !== null ? $control.'-'.$value : null);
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
        'radio',
        null,
        null,
        array_values(array_filter([
            (string) config('ui.variants.radio.item', ''),
            is_string($caller) ? $caller : '',
        ], fn ($class) => $class !== '')),
    ));

    $attributes = $attributes->except('class')->merge(array_filter([
        'id' => $id,
        'name' => $control,
        'value' => $value,
    ], fn ($attribute) => $attribute !== null))->class($classes);

    if ($disabled) {
        $attributes = $attributes->merge(['disabled' => true]);
    }

    if ($isRequired) {
        $attributes = $attributes->merge(['required' => true]);
    }
@endphp

<label for="{{ $id }}" class="ui-radio-item flex items-start gap-2 text-sm text-ui-foreground">
    <input
        type="radio"
        {{ $attributes }}
        @if ($isInvalid) aria-invalid="true" @endif
        @if ($isRequired) aria-required="true" @endif
        @if ($describedBy !== []) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
    >

    @if ($icon !== null)
        <span class="ui-radio-icon shrink-0 text-ui-muted-foreground">{!! $icon !!}</span>
    @endif

    <span class="flex flex-col gap-0.5">
        @if ($label !== null)
            <span class="ui-radio-label font-medium">{{ $label }}</span>
        @endif

        @if ($description !== null)
            <span id="{{ $id }}-description" class="ui-radio-description text-sm text-ui-muted-foreground">{{ $description }}</span>
        @endif
    </span>
</label>
