@props([
    'length' => 6,
    'mode' => 'numeric',
    'private' => false,
    'autocomplete' => 'one-time-code',
    'submit' => false,
    'name' => null,
    'disabled' => false,
    'invalid' => false,
    'size' => null,
])

@php
    $length = max(1, (int) $length);
    $mode = in_array($mode, ['numeric', 'alpha', 'alphanumeric'], true) ? $mode : 'numeric';

    $patterns = [
        'numeric' => '[0-9]{'.$length.'}',
        'alpha' => '[A-Za-z]{'.$length.'}',
        'alphanumeric' => '[A-Za-z0-9]{'.$length.'}',
    ];

    $isPrivate = (bool) filter_var($private, FILTER_VALIDATE_BOOLEAN);
    $isDisabled = (bool) filter_var($disabled, FILTER_VALIDATE_BOOLEAN);
    $isInvalid = (bool) filter_var($invalid, FILTER_VALIDATE_BOOLEAN);
    $isSubmit = (bool) filter_var($submit, FILTER_VALIDATE_BOOLEAN);

    $caller = $attributes->get('class');
    $classes = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'otp', null, $size, is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    // The widget owns the value; the markup owns the constraints.
    $config = ['mode' => $mode, 'length' => $length, 'submit' => $isSubmit];

    $attributes = $attributes->except('class')->class($classes)->merge(array_filter([
        'type' => $isPrivate ? 'password' : 'text',
        'name' => $name,
        'maxlength' => $length,
        'pattern' => $patterns[$mode],
        'inputmode' => $mode === 'numeric' ? 'numeric' : 'text',
        'autocomplete' => $autocomplete,
        'disabled' => $isDisabled ?: null,
        'aria-invalid' => $isInvalid ? 'true' : null,
    ], fn ($value) => $value !== null));
@endphp

{{-- One field for the whole code: paste, autofill and screen readers keep working. --}}
<input
    x-data="uiOtp({{ \Illuminate\Support\Js::from($config) }})"
    x-on:input="onInput()"
    {{ $attributes }}
>
