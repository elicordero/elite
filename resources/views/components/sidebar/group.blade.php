@props([
    'label' => null,
])

<li {{ $attributes->class((string) config('ui.variants.sidebar.group', '')) }}>
    @if ($label !== null)
        <div class="{{ config('ui.variants.sidebar.group-label', '') }}">{{ $label }}</div>
    @endif

    <ul class="flex list-none flex-col gap-1">{{ $slot }}</ul>
</li>
