@props([
    'label' => null,
    'align' => 'start',
    'checked' => false,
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
        'switch',
        null,
        null,
        is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $track = (string) config('ui.variants.switch.track', '');
    $thumb = (string) config('ui.variants.switch.thumb', '');

    $attributes = $attributes->except('class')->merge(array_filter([
        'id' => $id,
        'name' => $control,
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

    $wrapped = $label !== null || $ownDescription !== null;
@endphp

@if ($wrapped)
    <div class="ui-switch-field flex flex-col gap-1.5">
@endif

<label for="{{ $id }}" class="ui-switch-label inline-flex items-center gap-3 text-sm font-medium text-ui-foreground {{ $align === 'end' ? 'flex-row-reverse' : '' }}">
    <span class="relative inline-flex h-5 w-9 shrink-0 items-center">
        <input
            type="checkbox"
            role="switch"
            {{ $attributes }}
            @if ($isInvalid) aria-invalid="true" @endif
            @if ($isRequired) aria-required="true" @endif
            @if ($describedBy !== []) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
        >

        {{-- Track and thumb must stay siblings of the input: `peer-checked:` only
             matches siblings, which is what moves the thumb. --}}
        <span class="{{ $track }}" data-ui-switch-track aria-hidden="true"></span>
        <span class="{{ $thumb }}" data-ui-switch-thumb aria-hidden="true"></span>
    </span>

    @if ($label !== null)
        <span>{{ $label }}</span>

        @if ($isRequired)
            <span class="ui-field-required text-xs font-normal text-ui-destructive">{{ __('ui::messages.required') }}</span>
        @endif
    @endif
</label>

@if ($ownDescription !== null)
    <p id="{{ $id }}-description" class="ui-field-description text-sm text-ui-muted-foreground">{{ $ownDescription }}</p>
@endif

@if ($wrapped)
    </div>
@endif
