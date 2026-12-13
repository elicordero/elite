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

    $barClass = trim((string) config('ui.variants.chart.bar', '').' ui-chart-bar');
@endphp

@foreach ($geometry->bars() as $bar)
    <rect
        x="{{ round($bar[0], 2) }}"
        y="{{ round($bar[1], 2) }}"
        width="{{ round($bar[2], 2) }}"
        height="{{ round($bar[3], 2) }}"
        @if ($color !== null) fill="{{ $color }}" @endif
        class="{{ $barClass }}"
    />
@endforeach
