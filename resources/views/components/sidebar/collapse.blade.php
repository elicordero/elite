@props([
    'label' => null,
])

@php
    $label = $label ?? __('ui::messages.toggle_sidebar');
@endphp

{{-- Bound to the surrounding uiSidebar widget; the state lives on the aside element. --}}
<button
    type="button"
    x-on:click="toggle()"
    x-bind:aria-expanded="collapsed ? 'false' : 'true'"
    aria-label="{{ $label }}"
    {{ $attributes->class('inline-flex size-8 shrink-0 items-center justify-center rounded-[var(--ui-radius-sm)] text-ui-muted-foreground hover:bg-ui-accent hover:text-ui-accent-foreground focus-visible:ring-2 focus-visible:ring-ui-ring focus-visible:outline-none') }}
>
    <span aria-hidden="true"><ui:icon name="panel-left" size="sm" /></span>
</button>
