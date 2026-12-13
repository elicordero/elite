@props([
    'name',
    'label' => null,
    'disabled' => false,
    'icon' => null,
])

@aware([
    'default' => null,
])

@php
    $selected = (string) $default === (string) $name;
    $key = \Illuminate\Support\Str::slug($name);

    $caller = $attributes->get('class');

    $classes = trim(implode(' ', array_filter([
        (string) config('ui.variants.tabs.tab', ''),
        $selected ? (string) config('ui.variants.tabs.tab-active', '') : '',
        is_string($caller) ? $caller : '',
    ])));
@endphp

<button
    type="button"
    role="tab"
    id="ui-tab-{{ $key }}"
    data-ui-tab="{{ $name }}"
    aria-selected="{{ $selected ? 'true' : 'false' }}"
    aria-controls="ui-tab-{{ $key }}-panel"
    @if ($disabled) disabled aria-disabled="true" @endif
    tabindex="{{ $selected && ! $disabled ? '0' : '-1' }}"
    {{ $attributes->except('class')->class($classes) }}
>
    @if ($icon !== null)
        <ui:icon :name="$icon" class="size-4" />
    @endif

    {{ $label }}
</button>
