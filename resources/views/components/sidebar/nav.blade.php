@props([
    'label' => 'Navigation',
])

<nav
    @if ($label !== null) aria-label="{{ $label }}" @endif
    {{ $attributes->class((string) config('ui.variants.sidebar.nav', '')) }}
>
    <ul class="flex list-none flex-col gap-1">{{ $slot }}</ul>
</nav>
