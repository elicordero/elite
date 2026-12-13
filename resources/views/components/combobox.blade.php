@props([
    'placeholder' => null,
    'empty' => null,
    'searchable' => true,
    'disabled' => false,
    'invalid' => false,
    'name' => null,
    'size' => null,
])

@php
    $searchable = filter_var($searchable, FILTER_VALIDATE_BOOLEAN);
    $disabled = filter_var($disabled, FILTER_VALIDATE_BOOLEAN);
    $invalid = filter_var($invalid, FILTER_VALIDATE_BOOLEAN);

    $placeholder ??= __('ui::messages.select_placeholder');
    $empty ??= __('ui::messages.no_results');

    $listboxId = 'ui-listbox-'.\Illuminate\Support\Str::random(8);

    $caller = $attributes->get('class');
    $inputClasses = trim(app(\EliCordero\Ui\Ui::class)->classes(
        'combobox',
        null,
        $size,
        is_string($caller) && $caller !== '' ? [$caller] : [],
    ));

    $panelClasses = (string) config('ui.variants.combobox.panel', '');
    $emptyClasses = (string) config('ui.variants.combobox.empty', '');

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

    // Binding attributes belong to the hidden value input: the visible input
    // holds the typed query, never the chosen value.
    $binding = $attributes->whereStartsWith('wire:model')->merge($attributes->only('wire:change')->getAttributes());

    $attributes = $attributes->except(array_merge(
        array_keys($attributes->whereStartsWith('wire:model')->getAttributes()),
        ['class', 'wire:change'],
    ));
@endphp

{{-- Closed until the runtime opens it; without Livewire the panel stays hidden. --}}
<div
    x-data="uiCombobox({{ \Illuminate\Support\Js::from(['listboxId' => $listboxId]) }})"
    class="relative"
>
    <input
        x-ref="input"
        type="text"
        role="combobox"
        autocomplete="off"
        placeholder="{{ $placeholder }}"
        aria-expanded="false"
        x-bind:aria-expanded="open ? 'true' : 'false'"
        aria-controls="{{ $listboxId }}"
        x-bind:aria-activedescendant="active"
        aria-autocomplete="{{ $searchable ? 'list' : 'none' }}"
        @click="openList()"
        @keydown="onKeydown($event)"
        @if ($searchable) @input="query = $event.target.value; filter()" @endif
        @if ($disabled) disabled @endif
        @if ($invalid) aria-invalid="true" @endif
        {{ $attributes->class($inputClasses) }}
    >

    @if ($liveTarget !== null)
        <ui:field.loading target="{{ $liveTarget }}" class="absolute right-2 top-1/2 -translate-y-1/2" />
    @endif

    {{-- The selected value lands here, so a bound property sees a real input. --}}
    @if ($name !== null || $binding->isNotEmpty())
        <input type="hidden" @if ($name !== null) name="{{ $name }}" @endif x-ref="value" x-bind:value="value" {{ $binding }}>
    @endif

    <div
        id="{{ $listboxId }}"
        x-ref="list"
        role="listbox"
        x-show="open"
        @click="select($event)"
        class="{{ $panelClasses }}"
        style="display: none;"
    >
        {{ $slot }}

        <div class="{{ $emptyClasses }}" x-show="!selectable().length" style="display: none;">{{ $empty }}</div>
    </div>
</div>
