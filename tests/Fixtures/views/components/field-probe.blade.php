@aware([
    'name' => null,
    'invalid' => null,
    'required' => false,
    'description' => null,
])

@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;

    $control = $attributes->get('name') ?? $name;
    $id = $attributes->get('id') ?? $control;
    $isInvalid = $invalid ?? ($control !== null && $errors->has($control));
    $isRequired = $required;

    $describedBy = [];

    if ($description !== null && $id !== null) {
        $describedBy[] = $id.'-description';
    }

    if ($isInvalid && $control !== null) {
        $describedBy[] = $control.'-error';
    }
@endphp

<input
    {{ $attributes->merge(array_filter([
        'id' => $id,
        'name' => $control,
    ], fn ($value) => $value !== null)) }}
    @if ($isInvalid) aria-invalid="true" @endif
    @if ($isRequired) aria-required="true" @endif
    @if ($describedBy !== []) aria-describedby="{{ implode(' ', $describedBy) }}" @endif
>
