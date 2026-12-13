@props([
    'labels' => [],
    'series' => [],
    'height' => 160,
    'label' => '',
    'baseline' => 'zero',
])

@php
    $ui = app(\EliCordero\Ui\Ui::class);

    $tableId = 'ui-chart-'.\Illuminate\Support\Str::random(8);

    $svgClass = $ui->classes('chart');
    $tableClass = (string) config('ui.variants.chart.table', 'sr-only');

    $series = array_values(array_map(
        static fn (array $entry): array => [
            'name' => (string) ($entry['name'] ?? ''),
            'values' => array_values((array) ($entry['values'] ?? [])),
        ],
        $series,
    ));

    $labels = array_values($labels);

    $rowCount = count($labels);

    foreach ($series as $entry) {
        $rowCount = max($rowCount, count($entry['values']));
    }
@endphp

<figure {{ $attributes }}>
    <svg
        role="img"
        aria-label="{{ $label }}"
        aria-describedby="{{ $tableId }}"
        viewBox="0 0 320 160"
        width="100%"
        height="{{ (int) $height }}"
        preserveAspectRatio="xMidYMid meet"
        class="{{ $svgClass }}"
    >
        {{ $slot }}
    </svg>

    <table id="{{ $tableId }}" class="{{ $tableClass }}">
        @if ($rowCount > 0)
            <thead>
                <tr>
                    <th scope="col"></th>

                    @foreach ($series as $entry)
                        <th scope="col">{{ $entry['name'] }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @for ($index = 0; $index < $rowCount; $index++)
                    <tr>
                        <th scope="row">{{ $labels[$index] ?? '' }}</th>

                        @foreach ($series as $entry)
                            <td>{{ $entry['values'][$index] ?? '' }}</td>
                        @endforeach
                    </tr>
                @endfor
            </tbody>
        @endif
    </table>
</figure>
