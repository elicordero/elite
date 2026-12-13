@props([
    'colspan' => null,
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

    $classes = trim((string) config('ui.variants.table.cell', '').' '.$alignment);

    if ($sticky) {
        $classes = trim($classes.' '.(string) config('ui.variants.table.sticky', ''));
    }
@endphp

<td
    @if ($colspan !== null) colspan="{{ (int) $colspan }}" @endif
    {{ $attributes->class($classes) }}
>
    {{ $slot }}
</td>
