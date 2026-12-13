@props([
    'placeholder' => null,
    'empty' => null,
])

@php
    $placeholder ??= __('ui::messages.search');
    $empty ??= __('ui::messages.no_results');

    $listboxId = 'ui-listbox-'.\Illuminate\Support\Str::random(8);

    $panelClasses = (string) config('ui.variants.command.panel', '');
    $listClasses = (string) config('ui.variants.command.list', '');
    $emptyClasses = (string) config('ui.variants.command.empty', '');

    $caller = $attributes->get('class');
    $panelClasses = trim(implode(' ', array_filter([
        $panelClasses,
        is_string($caller) && $caller !== '' ? $caller : '',
    ], fn ($class) => $class !== '')));

    $attributes = $attributes->except('class');
@endphp

{{-- Same widget as the combobox: the palette only changes what each item does. --}}
<div
    x-data="uiCombobox({{ \Illuminate\Support\Js::from(['listboxId' => $listboxId, 'open' => true, 'activate' => true]) }})"
    {{ $attributes->class($panelClasses) }}
>
    <ui:command.input :placeholder="$placeholder" :listbox-id="$listboxId" />

    <div
        id="{{ $listboxId }}"
        x-ref="list"
        role="listbox"
        x-show="open"
        @click="select($event)"
        class="{{ $listClasses }}"
    >
        {{ $slot }}

        <div class="{{ $emptyClasses }}" x-show="!selectable().length">{{ $empty }}</div>
    </div>
</div>
