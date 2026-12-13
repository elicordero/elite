@aware(['series' => [], 'labels' => [], 'baseline' => 'zero'])
@props([
    'axis' => 'y',
    'tickCount' => 4,
    'format' => null,
])

@php
    $values = [];

    foreach ($series as $entry) {
        foreach ((array) ($entry['values'] ?? []) as $value) {
            $values[] = $value;
        }
    }

    $geometry = new \EliCordero\Ui\Support\ChartGeometry($values, baseline: (string) $baseline);

    $tickClass = (string) config('ui.variants.chart.tick', '');

    $formatLabel = static function (float $value) use ($format): string {
        if (is_callable($format)) {
            return (string) $format($value);
        }

        if (is_string($format) && $format !== '') {
            return sprintf($format, $value);
        }

        return (string) round($value, 2);
    };

    $labels = array_values($labels);
@endphp

@if ($axis === 'x')
    {{-- The x scale matches ChartGeometry's default 320x160 viewBox with 8px padding. --}}
    @php
        $count = count($labels);

        $x = static fn (int $index): float => $count === 1
            ? 160.0
            : 8.0 + $index * (304.0 / max($count - 1, 1));
    @endphp

    @foreach ($labels as $index => $text)
        <text x="{{ round($x($index), 2) }}" y="158" text-anchor="middle" class="{{ $tickClass }}">{{ $text }}</text>
    @endforeach
@else
    @foreach ($geometry->ticks((int) $tickCount) as $value)
        <text x="0" y="{{ round($geometry->yFor((float) $value), 2) }}" dominant-baseline="middle" class="{{ $tickClass }}">{{ $formatLabel((float) $value) }}</text>
    @endforeach
@endif
