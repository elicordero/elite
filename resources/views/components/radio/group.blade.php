@props([
    'label' => null,
])

@aware([
    'name' => null,
    'invalid' => null,
    'required' => false,
    'description' => null,
])

@php
    $control = $attributes->get('name') ?? $name;
    $ownDescription = $attributes->get('description');
    $caller = $attributes->get('class');
    $isRequired = $required || (bool) $attributes->get('required');

    $attributes = $attributes->except(['name', 'invalid', 'description', 'class', 'required']);

    $id = $attributes->get('id') ?? $control;

    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'radio',
        null,
        null,
        is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $groupClasses = (string) config('ui.variants.radio.group', '');
    $wrapped = $label !== null || $ownDescription !== null;
@endphp

@if ($wrapped)
    <fieldset {{ $attributes->class($classes) }} @if ($ownDescription !== null) aria-describedby="{{ $id }}-description" @endif>
        @if ($label !== null)
            <legend class="ui-field-label flex items-center gap-1.5 text-sm font-medium text-ui-foreground">
                <span>{{ $label }}</span>

                @if ($isRequired)
                    <span class="ui-field-required text-xs font-normal text-ui-destructive">{{ __('ui::messages.required') }}</span>
                @endif
            </legend>
        @endif

        @if ($ownDescription !== null)
            <p id="{{ $id }}-description" class="ui-field-description mt-1 text-sm text-ui-muted-foreground">{{ $ownDescription }}</p>
        @endif

        <div class="ui-radio-group {{ $groupClasses }}">{{ $slot }}</div>
    </fieldset>
@else
    <div {{ $attributes->class(trim('ui-radio-group '.$groupClasses.' '.$classes)) }}>{{ $slot }}</div>
@endif
