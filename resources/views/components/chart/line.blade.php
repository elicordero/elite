@aware(['series' => [], 'baseline' => 'zero'])
@props([
    'values' => null,
    'field' => 0,
])

@php
    $index = (int) $field;

    $values = $values === null
        ? (array) ($series[$index]['values'] ?? [])
        : (array) $values;

    $geometry = new \EliCordero\Ui\Support\ChartGeometry($values, baseline: (string) $baseline);

    $palette = array_values((array) config('ui.variants.chart.palette', []));
    $color = $palette === [] ? null : $palette[$index % count($palette)];

    $lineClass = (string) config('ui.variants.chart.line', '');
@endphp

@if (! $geometry->empty())
    <path
        d="{{ $geometry->path() }}"
        @if ($color !== null) stroke="{{ $color }}" @endif
        class="{{ $lineClass }}"
    />
@endif
