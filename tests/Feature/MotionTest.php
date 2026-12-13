<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function motionPanelTag(string $html, string $name): string
{
    preg_match('/<div\b[^>]*data-ui-tab-panel="'.preg_quote($name, '/').'"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

it('marks the chart line and bars with their CSS-only entrance classes', function (): void {
    $line = Blade::render(<<<'BLADE'
        <ui:chart label="Revenue" :labels="['Jan', 'Feb']" :series="[['name' => 'Revenue', 'values' => [4, 7]]]">
            <ui:chart.line />
        </ui:chart>
        BLADE);

    $bars = Blade::render(<<<'BLADE'
        <ui:chart label="Revenue" :labels="['Jan', 'Feb', 'Mar']" :series="[['name' => 'Revenue', 'values' => [10, 20, 30]]]">
            <ui:chart.bar />
        </ui:chart>
        BLADE);

    preg_match('/<path\b[^>]*>/', $line, $paths);
    preg_match_all('/<rect\b[^>]*>/', $bars, $rects);

    expect($paths[0] ?? '')->toContain('ui-chart-line')
        ->and($paths[0] ?? '')->toContain('--ui-chart-length:')
        ->and($rects[0])->toHaveCount(3);

    foreach ($rects[0] as $rect) {
        expect($rect)->toContain('ui-chart-bar');
    }
});

it('draws chart marks without any interaction handler', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:chart label="Still" :labels="['Jan', 'Feb']" :series="[['name' => 'S', 'values' => [1, 2]]]">
            <ui:chart.axis />
            <ui:chart.line />
            <ui:chart.bar />
        </ui:chart>
        BLADE);

    expect($html)
        ->not->toContain('onmouseover')
        ->not->toContain('onpointer')
        ->not->toContain('@click');
});

it('marks the accordion details element as a disclosure target', function (): void {
    $html = Blade::render('<ui:accordion.item heading="Shipping">Ships in two days.</ui:accordion.item>');

    expect($html)->toMatch('/<details\b[^>]*data-ui-disclosure/');
});

it('binds the tab panel transition and its reduced-motion neutralizer', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:tabs default="first">
            <ui:tab name="first" label="First" />
            <ui:tab name="second" label="Second" />
            <x-slot:panels>
                <ui:tab.panel name="first">First content</ui:tab.panel>
                <ui:tab.panel name="second">Second content</ui:tab.panel>
            </x-slot:panels>
        </ui:tabs>
        BLADE);

    expect(motionPanelTag($html, 'first'))
        ->toContain('ui-transition')
        ->toContain('motion-reduce:transition-none')
        ->toContain('opacity-100')
        ->toContain('translate-y-0')
        ->and(motionPanelTag($html, 'second'))
        ->toContain('ui-transition')
        ->toContain('motion-reduce:transition-none')
        ->toContain('opacity-0')
        ->toContain('translate-y-0.5');
});

it('ships reduced-motion rules for chart marks and detail content', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2).'/resources/css/components.css');

    expect($css)
        ->toMatch('/@media \(prefers-reduced-motion: reduce\) \{\s*\.ui-chart-line,\s*\.ui-chart-bar \{[^}]*animation: none/s')
        ->toMatch('/@media \(prefers-reduced-motion: reduce\) \{\s*details\[data-ui-disclosure\]::details-content \{\s*transition: none;/s');
});
