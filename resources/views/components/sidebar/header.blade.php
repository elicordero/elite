@props([])

<div {{ $attributes->class((string) config('ui.variants.sidebar.header', '')) }}>
    {{ $slot }}
</div>
