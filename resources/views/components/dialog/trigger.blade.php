@props([
    'for',
])

<button
    type="button"
    aria-haspopup="dialog"
    x-on:click="$dispatch('ui-dialog-open', { name: {{ \Illuminate\Support\Js::from($for) }} })"
    {{ $attributes }}
>{{ $slot }}</button>
