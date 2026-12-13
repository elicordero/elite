<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * Hover, focus and Escape timing live in the browser; these tests cover the
 * markup contract and the configuration that reaches the widget.
 */
function tooltipPanelTag(string $html): string
{
    preg_match('/<span\b[^>]*\brole="tooltip"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function tooltipPanelClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', tooltipPanelTag($html), $matches);

    return $matches[1] ?? '';
}

function tooltipPanelParentClasses(string $html): string
{
    libxml_use_internal_errors(true);

    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html);

    $panel = (new DOMXPath($document))->query('//span[@role="tooltip"]')->item(0);

    libxml_clear_errors();

    return $panel !== null && $panel->parentNode instanceof DOMElement
        ? $panel->parentNode->getAttribute('class')
        : '';
}

it('describes the trigger with the tooltip it references', function (): void {
    $html = Blade::render('<ui:tooltip content="Saves the draft"><button type="button">Save</button></ui:tooltip>');

    preg_match('/aria-describedby="([^"]+)"/', $html, $matches);

    $id = $matches[1] ?? '';

    expect($id)->toStartWith('ui-tooltip-')
        ->and($html)->toContain('<span id="'.$id.'" role="tooltip"');
});

it('renders the tooltip content as text with nothing focusable inside', function (): void {
    $html = Blade::render("<ui:tooltip content='Read the <em>guide</em> first'><button type=\"button\">Save</button></ui:tooltip>");

    preg_match('/<span\b[^>]*\brole="tooltip"[^>]*>(.*?)<\/span>/s', $html, $matches);

    $text = $matches[1] ?? '';

    expect(tooltipPanelTag($html))->toContain('role="tooltip"')
        ->not->toContain('tabindex')
        ->not->toContain('href')
        ->and($html)->toContain('&lt;em&gt;guide&lt;/em&gt;')
        ->and($text)->toContain('guide')
        ->not->toContain('<');
});

it('renders no panel and no description reference when disabled', function (): void {
    $html = Blade::render('<ui:tooltip content="Saves the draft" disabled><button type="button">Save</button></ui:tooltip>');

    expect($html)->not->toContain('role="tooltip"')
        ->not->toContain('aria-describedby')
        ->not->toContain('x-data')
        ->toContain('relative')
        ->toContain('Save');
});

it('gives every position and align combination its own placement', function (): void {
    $placements = [];

    foreach (['top', 'right', 'bottom', 'left'] as $position) {
        foreach (['center', 'start', 'end'] as $align) {
            $placements[$position.'-'.$align] = tooltipPanelClasses(
                Blade::render('<ui:tooltip content="Hint" position="'.$position.'" align="'.$align.'">Trigger</ui:tooltip>'),
            );
        }
    }

    expect($placements)->toHaveCount(12)
        ->and(array_unique($placements))->toHaveCount(12)
        ->and($placements['top-center'])->toContain('bottom-full')
        ->toContain('left-1/2 -translate-x-1/2')
        ->and($placements['bottom-start'])->toContain('top-full')
        ->toContain('left-0')
        ->and($placements['left-end'])->toContain('right-full')
        ->toContain('right-0')
        ->and($placements['right-center'])->toContain('left-full')
        ->toContain('top-1/2')
        ->toContain('-translate-y-1/2');
});

it('defaults to the top center placement', function (): void {
    $default = tooltipPanelClasses(Blade::render('<ui:tooltip content="Hint">Trigger</ui:tooltip>'));
    $explicit = tooltipPanelClasses(Blade::render('<ui:tooltip content="Hint" position="top" align="center">Trigger</ui:tooltip>'));

    expect($default)->toBe($explicit)
        ->toContain('bottom-full')
        ->toContain('left-1/2');
});

it('hands the configured delay to the widget', function (): void {
    $default = Blade::render('<ui:tooltip content="Hint">Trigger</ui:tooltip>');
    $custom = Blade::render('<ui:tooltip content="Hint" delay="700">Trigger</ui:tooltip>');

    expect($default)->toContain('uiTooltip({ delay: 300 })')
        ->and($custom)->toContain('uiTooltip({ delay: 700 })')
        ->not->toContain('uiTooltip({ delay: 300 })');
});

it('offsets the panel by the gap in the direction it faces', function (): void {
    $top = Blade::render('<ui:tooltip content="Hint" gap="8">Trigger</ui:tooltip>');
    $left = Blade::render('<ui:tooltip content="Hint" gap="12" position="left">Trigger</ui:tooltip>');

    expect($top)->toContain('margin-bottom: 8px')
        ->and($left)->toContain('margin-right: 12px');
});

it('anchors the panel inside the relative trigger container', function (): void {
    $html = Blade::render('<ui:tooltip content="Hint"><button type="button">Save</button></ui:tooltip>');

    expect(tooltipPanelParentClasses($html))->toContain('relative')
        ->and(strpos($html, 'role="tooltip"'))->toBeGreaterThan(strpos($html, '<button type="button">Save</button>'));
});

it('ships a floating runtime that registers both widgets and cleans up', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-floating.js');

    expect($script)
        ->not->toContain('import ')
        ->not->toContain('Alpine.start')
        ->toContain('if (!window.Ui)')
        ->toContain("Ui.register('uiTooltip'")
        ->toContain("Ui.register('uiPopover'")
        ->toContain('clearTimeout')
        ->toContain('removeEventListener')
        ->and(substr_count($script, 'removeEventListener'))->toBeGreaterThanOrEqual(3)
        ->and(substr_count($script, 'destroy: function ()'))->toBe(2)
        ->and(preg_match_all('/destroy: function \(\) \{\s*this\.(?:hide|close)\(\)/', $script))->toBe(2);
});

it('keeps tooltip focus handling in the browser', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-floating.js');

    expect($script)->not->toContain('.focus()');
});
