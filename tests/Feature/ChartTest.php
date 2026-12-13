<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function uiChartTableNumbers(string $html): array
{
    preg_match('/<table\b.*?<\/table>/s', $html, $table);

    preg_match_all('/<td>(.*?)<\/td>/s', $table[0] ?? '', $matches);

    return array_map(trim(...), $matches[1]);
}

function uiChartLine(): string
{
    return Blade::render(<<<'BLADE'
    <ui:chart label="Revenue" :labels="['Jan', 'Feb']" :series="[['name' => 'Revenue', 'values' => [4, 7]]]">
        <ui:chart.line />
    </ui:chart>
    BLADE);
}

it('renders an svg with an image role and no canvas or script', function (): void {
    $html = uiChartLine();

    expect($html)
        ->toContain('<svg')
        ->toContain('role="img"')
        ->toContain('aria-label="Revenue"')
        ->not->toContain('<canvas')
        ->not->toContain('<script');
});

it('draws a line part as a path on the zero-baseline scale', function (): void {
    $html = uiChartLine();

    expect($html)
        ->toContain('<path')
        ->toContain('d="M 8 69.71 L 312 8"')
        ->not->toContain('<rect');
});

it('draws a bar part as one rectangle per value', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Revenue" :labels="['Jan', 'Feb', 'Mar']" :series="[['name' => 'Revenue', 'values' => [10, 20, 30]]]">
        <ui:chart.bar />
    </ui:chart>
    BLADE);

    preg_match_all('/<rect\b[^>]*\bheight="([^"]+)"/', $html, $heights);

    expect(substr_count($html, '<rect'))->toBe(3)
        ->and($heights[1])->toHaveCount(3)
        ->and(array_unique($heights[1]))->toHaveCount(3)
        ->and($heights[1])->not->toContain('0')
        ->and($html)->not->toContain('<path');
});

it('renders the requested number of y ticks with the requested format', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Ticks" :labels="['A', 'B']" :series="[['name' => 'S', 'values' => [0, 12]]]">
        <ui:chart.axis :tick-count="3" :format="$format" />
    </ui:chart>
    BLADE, ['format' => static fn (float $value): string => number_format($value, 1)]);

    expect(substr_count($html, '<text'))->toBe(3)
        ->and($html)
        ->toContain('>0.0</text>')
        ->toContain('>6.0</text>')
        ->toContain('>12.0</text>');
});

it('renders one x axis label per data label', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Labels" :labels="['Jan', 'Feb']" :series="[['name' => 'S', 'values' => [1, 2]]]">
        <ui:chart.axis axis="x" />
    </ui:chart>
    BLADE);

    expect(substr_count($html, '<text'))->toBe(2)
        ->and($html)
        ->toContain('>Jan</text>')
        ->toContain('>Feb</text>');
});

it('shares one domain between the line and the axis for both baselines', function (): void {
    $default = Blade::render(<<<'BLADE'
    <ui:chart label="Trend" :labels="['a', 'b', 'c']" :series="[['name' => 'S', 'values' => [10, 20, 30]]]">
        <ui:chart.line />
        <ui:chart.axis :tick-count="4" />
    </ui:chart>
    BLADE);

    $zoomed = Blade::render(<<<'BLADE'
    <ui:chart label="Trend" baseline="min" :labels="['a', 'b', 'c']" :series="[['name' => 'S', 'values' => [10, 20, 30]]]">
        <ui:chart.line />
        <ui:chart.axis :tick-count="3" />
    </ui:chart>
    BLADE);

    expect($default)
        ->toContain('d="M 8 104 L 160 56 L 312 8"')
        ->toMatch('/<text[^>]*y="56"[^>]*>20<\/text>/')
        ->and($zoomed)
        ->toContain('d="M 8 152 L 160 80 L 312 8"')
        ->toMatch('/<text[^>]*y="80"[^>]*>20<\/text>/');
});

it('references a visually hidden table carrying the plotted line numbers in order', function (): void {
    $html = uiChartLine();

    preg_match('/aria-describedby="([^"]+)"/', $html, $describedBy);
    $tableId = $describedBy[1] ?? '';

    expect($tableId)->toStartWith('ui-chart-')
        ->and($html)->toContain('<table id="'.$tableId.'"')
        ->and($html)->toContain('sr-only')
        ->and(uiChartTableNumbers($html))->toBe(['4', '7']);
});

it('lists the plotted bar numbers in order in the hidden table', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Bars" :labels="['Jan', 'Feb', 'Mar']" :series="[['name' => 'Bars', 'values' => [3, 9, 5]]]">
        <ui:chart.bar />
    </ui:chart>
    BLADE);

    expect(uiChartTableNumbers($html))->toBe(['3', '9', '5']);
});

it('renders no marks for an empty series but keeps the accessible name', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Empty chart">
        <ui:chart.line :values="[]" />
        <ui:chart.bar :values="[]" />
    </ui:chart>
    BLADE);

    expect($html)
        ->toContain('<svg')
        ->toContain('aria-label="Empty chart"')
        ->toContain('<table')
        ->not->toContain('<path')
        ->not->toContain('<rect');
});

it('honours the height prop without changing the viewBox', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Tall" height="240" :labels="['Jan']" :series="[['name' => 'S', 'values' => [4]]]">
        <ui:chart.line />
    </ui:chart>
    BLADE);

    expect($html)
        ->toContain('height="240"')
        ->toContain('viewBox="0 0 320 160"');
});

it('renders no hover or interactive handlers', function (): void {
    $html = Blade::render(<<<'BLADE'
    <ui:chart label="Still" :labels="['Jan', 'Feb']" :series="[['name' => 'S', 'values' => [1, 2]]]">
        <ui:chart.axis />
        <ui:chart.line />
        <ui:chart.bar />
    </ui:chart>
    BLADE);

    expect($html)
        ->not->toContain('mouseover')
        ->not->toContain('mouseenter')
        ->not->toContain('x-on:')
        ->not->toContain('hover')
        ->not->toContain('tooltip')
        ->not->toContain('animate');
});
