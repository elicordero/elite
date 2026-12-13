@props([
    'for',
    'label' => null,
])

<button
    type="button"
    aria-label="{{ $label ?? __('ui::messages.close') }}"
    x-on:click="$dispatch('ui-dialog-close', { name: {{ \Illuminate\Support\Js::from($for) }} })"
    {{ $attributes }}
>{{ $slot }}</button>
