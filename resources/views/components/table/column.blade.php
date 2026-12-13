@props([
    'key' => '',
    'sortable' => false,
    'sorted' => false,
    'direction' => 'asc',
    'align' => 'left',
    'sticky' => false,
])

@php
    $alignments = [
        'left' => 'text-left',
        'center' => 'text-center',
        'right' => 'text-right',
    ];

    $alignment = $alignments[strtolower((string) $align)] ?? $alignments['left'];

    $classes = trim((string) config('ui.variants.table.header', ''));
    $classes = trim(preg_replace('/\btext-(?:left|center|right)\b/', '', $classes).' '.$alignment);

    if ($sticky) {
        $classes = trim($classes.' '.(string) config('ui.variants.table.sticky', ''));
    }

    $direction = strtolower((string) $direction) === 'desc' ? 'desc' : 'asc';

    $ariaSort = ! $sorted ? 'none' : ($direction === 'desc' ? 'descending' : 'ascending');
    $next = $sorted ? ($direction === 'asc' ? 'desc' : 'asc') : 'asc';
@endphp

<th scope="col" @if ($sortable) aria-sort="{{ $ariaSort }}" @endif {{ $attributes->class($classes) }}>
    @if ($sortable)
        <button type="button" class="{{ config('ui.variants.table.sort', '') }}" data-column="{{ $key }}" data-direction="{{ $next }}" x-on:click="$dispatch('ui-table-sort', { column: {{ \Illuminate\Support\Js::from($key) }}, direction: {{ \Illuminate\Support\Js::from($next) }} })">{{ $slot }}</button>
    @else
        {{ $slot }}
    @endif
</th>
