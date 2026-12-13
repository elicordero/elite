<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function tabsMarkup(string $default = 'first', string $extra = '', ?string $panels = null): string
{
    $panels ??= <<<'BLADE'
        <x-slot:panels>
            <ui:tab.panel name="first">First content</ui:tab.panel>
            <ui:tab.panel name="second">Second content</ui:tab.panel>
        </x-slot:panels>
        BLADE;

    return Blade::render(<<<BLADE
        <ui:tabs default="{$default}"{$extra}>
            <ui:tab name="first" label="First" />
            <ui:tab name="second" label="Second" />
            {$panels}
        </ui:tabs>
        BLADE);
}

function tabsTags(string $html, string $tag, string $role): array
{
    preg_match_all('/<'.$tag.'\b[^>]*role="'.$role.'"[^>]*>/', $html, $matches);

    return $matches[0];
}

function tabsRuntime(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-tabs.js');
}

it('wires the tablist, tabs and tabpanels with labels', function (): void {
    $html = tabsMarkup();

    $flat = preg_replace('/\s+/', ' ', $html);

    expect(substr_count($html, 'role="tablist"'))->toBe(1)
        ->and(tabsTags($html, 'button', 'tab'))->toHaveCount(2)
        ->and(tabsTags($html, 'div', 'tabpanel'))->toHaveCount(2)
        ->and($flat)->toContain('> First </button>')
        ->toContain('> Second </button>')
        ->toContain('aria-controls="ui-tab-first-panel"')
        ->toContain('id="ui-tab-first-panel"')
        ->toContain('aria-labelledby="ui-tab-first"')
        ->toContain('aria-controls="ui-tab-second-panel"')
        ->toContain('aria-labelledby="ui-tab-second"');
});

it('marks exactly one tab selected', function (): void {
    $html = tabsMarkup();
    $tabs = tabsTags($html, 'button', 'tab');

    expect(substr_count($html, 'aria-selected="true"'))->toBe(1)
        ->and($tabs[0])->toContain('aria-selected="true"')
        ->and($tabs[1])->toContain('aria-selected="false"');
});

it('honours the default prop as the initial selection', function (): void {
    $html = tabsMarkup('second');
    $tabs = tabsTags($html, 'button', 'tab');

    expect($tabs[0])->toContain('aria-selected="false"')
        ->and($tabs[1])->toContain('aria-selected="true"');
});

it('applies a roving tabindex: 0 on the selected tab and -1 on the rest', function (): void {
    $tabs = tabsTags(tabsMarkup(), 'button', 'tab');

    expect($tabs[0])->toContain('tabindex="0"')
        ->and($tabs[0])->not->toContain('tabindex="-1"')
        ->and($tabs[1])->toContain('tabindex="-1"')
        ->and($tabs[1])->not->toContain('tabindex="0"');
});

it('announces a disabled tab as disabled and keeps it out of the roving order', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:tabs default="first">
            <ui:tab name="first" label="First" />
            <ui:tab name="second" label="Second" disabled />
        </ui:tabs>
        BLADE);

    $tabs = tabsTags($html, 'button', 'tab');

    expect($tabs[1])->toContain('disabled')
        ->toContain('aria-disabled="true"')
        ->toContain('tabindex="-1"');
});

it('skips disabled tabs in the runtime keyboard loop via a DOM query', function (): void {
    $script = tabsRuntime();

    expect($script)->toContain('[role="tab"]:not([disabled])')
        ->and($script)->toContain('tab.disabled');
});

it('makes an empty panel focusable and leaves a panel with focusable content alone', function (): void {
    $empty = tabsTags(tabsMarkup(), 'div', 'tabpanel');
    $withButton = tabsTags(tabsMarkup('first', '', <<<'BLADE'
        <x-slot:panels>
            <ui:tab.panel name="first"><button type="button">Do it</button></ui:tab.panel>
            <ui:tab.panel name="second"><a href="#">More</a></ui:tab.panel>
        </x-slot:panels>
        BLADE), 'div', 'tabpanel');

    expect($empty[0])->toContain('tabindex="0"')
        ->and($withButton[0])->not->toContain('tabindex')
        ->and($withButton[1])->not->toContain('tabindex');
});

it('marks the tablist as vertical when the vertical prop is set', function (): void {
    $vertical = tabsMarkup('first', ' vertical');
    $horizontal = tabsMarkup();

    expect($vertical)->toMatch('/role="tablist"[^>]*aria-orientation="vertical"/s')
        ->and($horizontal)->not->toContain('aria-orientation');
});

it('documents the server selection event in the widget config', function (): void {
    $html = tabsMarkup('second');

    preg_match('/x-data="([^"]*)"/', $html, $matches);

    $config = html_entity_decode($matches[1] ?? '');

    expect($config)->toContain('uiTabs(')
        ->toContain('ui-tabs-select')
        ->toContain('second')
        ->and(tabsRuntime())->toContain('document.addEventListener(this.event')
        ->toContain('document.removeEventListener(this.event');
});

it('ships a dependency-free runtime that registers uiTabs without starting alpine', function (): void {
    $script = tabsRuntime();

    expect($script)->toContain("window.Ui.register('uiTabs'")
        ->toContain('if (!window.Ui)')
        ->not->toContain('import ')
        ->not->toContain('Alpine.start')
        ->and(substr_count($script, 'Ui.register('))->toBe(1);
});

it('handles both axes with the arrow keys plus Home and End', function (): void {
    $script = tabsRuntime();

    expect($script)->toContain('ArrowRight')
        ->toContain('ArrowLeft')
        ->toContain('ArrowDown')
        ->toContain('ArrowUp')
        ->toContain('Home')
        ->toContain('End')
        ->toContain('this.vertical')
        ->toContain('preventDefault');
});
