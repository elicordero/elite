@props([
    'value' => null,
    'label' => null,
    'description' => null,
    'disabled' => false,
    'keywords' => null,
])

@php
    $disabled = filter_var($disabled, FILTER_VALIDATE_BOOLEAN);

    $id = 'ui-option-'.\Illuminate\Support\Str::random(8);

    $label ??= trim(strip_tags((string) $slot));
    $value ??= $label;

    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.combobox.option', ''),
        (string) $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $activeClasses = (string) config('ui.variants.combobox.option-active', '');

    $attributes = $attributes->except('class')->class($classes)->merge([
        'role' => 'option',
        'id' => $id,
        'data-value' => $value,
        'data-label' => $label,
        'aria-selected' => 'false',
    ]);

    if ($keywords !== null) {
        $attributes = $attributes->merge(['data-keywords' => $keywords]);
    }

    if ($disabled) {
        $attributes = $attributes->merge(['aria-disabled' => 'true']);
    }
@endphp

<div
    {{ $attributes }}
    x-bind:aria-selected="active === '{{ $id }}' ? 'true' : 'false'"
    x-bind:class="active === '{{ $id }}' ? '{{ $activeClasses }}' : ''"
>
    <span>{{ $label }}</span>

    @if ($description !== null)
        <span class="text-xs text-ui-muted-foreground">{{ $description }}</span>
    @endif
</div>
