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

    $lineClass = trim((string) config('ui.variants.chart.line', '').' ui-chart-line');

    // Approximate the polyline length so the dash starts hidden no matter how
    // spread the points are; CSS falls back to 1000 when the property is absent.
    $points = $geometry->points();
    $length = 0.0;

    for ($step = 1; $step < count($points); $step++) {
        $length += hypot($points[$step][0] - $points[$step - 1][0], $points[$step][1] - $points[$step - 1][1]);
    }

    $length = max(1, (int) round($length));
@endphp

@if (! $geometry->empty())
    <path
        d="{{ $geometry->path() }}"
        @if ($color !== null) stroke="{{ $color }}" @endif
        style="--ui-chart-length: {{ $length }}"
        class="{{ $lineClass }}"
    />
@endif
