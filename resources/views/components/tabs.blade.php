@props([
    'default' => null,
    'vertical' => false,
])

@php
    $caller = $attributes->get('class');

    $list = (string) config($vertical ? 'ui.variants.tabs.list-vertical' : 'ui.variants.tabs.list', '');

    $config = [
        'selected' => $default,
        'vertical' => (bool) $vertical,
        'active' => (string) config('ui.variants.tabs.tab-active', ''),
        'event' => 'ui-tabs-select',
    ];
@endphp

{{-- Tabs and panels are separate slots: ARIA requires tabpanels to be siblings of the tablist, not children. --}}
<div
    x-data="uiTabs({{ \Illuminate\Support\Js::from($config) }})"
    {{ $attributes->except('class')->class(trim('ui-tabs '.$caller)) }}
>
    <div
        role="tablist"
        @if ($vertical) aria-orientation="vertical" @endif
        class="{{ $list }}"
        x-on:keydown="onKeydown($event)"
    >
        {{ $slot }}
    </div>

    @isset($panels)
        {{ $panels }}
    @endisset
</div>
