@props([
    'href' => null,
    'value' => null,
    'label' => null,
    'disabled' => false,
])

@php
    $disabled = filter_var($disabled, FILTER_VALIDATE_BOOLEAN);

    $id = 'ui-option-'.\Illuminate\Support\Str::random(8);

    $label ??= trim(strip_tags((string) $slot));
    $value ??= $label;

    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.command.item', ''),
        (string) $attributes->get('class'),
    ], fn ($class) => $class !== '')));

    $activeClasses = (string) config('ui.variants.command.item-active', '');

    $attributes = $attributes->except('class')->class($classes)->merge([
        'role' => 'option',
        'id' => $id,
        'data-value' => $value,
        'data-label' => $label,
        'aria-selected' => 'false',
    ]);

    if ($disabled) {
        $attributes = $attributes->merge(['aria-disabled' => 'true']);
    }
@endphp

@if ($href !== null)
    <a href="{{ $href }}" {{ $attributes }} x-bind:aria-selected="active === '{{ $id }}' ? 'true' : 'false'" x-bind:class="active === '{{ $id }}' ? '{{ $activeClasses }}' : ''">{{ $slot }}</a>
@else
    <button type="button" {{ $attributes }} x-bind:aria-selected="active === '{{ $id }}' ? 'true' : 'false'" x-bind:class="active === '{{ $id }}' ? '{{ $activeClasses }}' : ''">{{ $slot }}</button>
@endif
