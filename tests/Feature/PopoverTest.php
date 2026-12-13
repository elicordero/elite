<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * Dismissal, focus and hovering are browser behaviour; these tests cover the
 * markup contract and the configuration that reaches the widget.
 */
function popoverPanelId(string $html): string
{
    preg_match('/id="(ui-popover-[^"]+)"/', $html, $matches);

    return $matches[1] ?? '';
}

function popoverPanelNode(string $html, string $id): ?DOMElement
{
    libxml_use_internal_errors(true);

    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html);

    $node = (new DOMXPath($document))->query('//*[@id="'.$id.'"]')->item(0);

    libxml_clear_errors();

    return $node instanceof DOMElement ? $node : null;
}

function popoverPanelClasses(string $html): string
{
    return popoverPanelNode($html, popoverPanelId($html))?->getAttribute('class') ?? '';
}

it('renders the trigger slot untouched so its own control stays the trigger', function (): void {
    $html = Blade::render('<ui:popover>
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    expect(substr_count($html, '<button'))->toBe(1)
        ->and($html)->toContain('>Filters</button>');
});

it('reports expansion from the trigger and references the panel it controls', function (): void {
    $html = Blade::render('<ui:popover>
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    $id = popoverPanelId($html);

    expect($id)->toStartWith('ui-popover-')
        ->and($html)->toContain('aria-expanded="false"')
        ->toContain('x-bind:aria-expanded="open ? \'true\' : \'false\'"')
        ->toContain('x-bind:aria-controls="panelId"')
        ->toContain('\u0022panelId\u0022:\u0022'.$id.'\u0022');
});

it('renders the trigger button from the button variant set', function (): void {
    $default = Blade::render('<ui:popover.trigger>Filters</ui:popover.trigger>');
    $primary = Blade::render('<ui:popover.trigger variant="primary" size="sm">Filters</ui:popover.trigger>');

    expect($default)->toContain('type="button"')
        ->toContain('border-ui-border')
        ->toContain('h-9')
        ->and($primary)->toContain('bg-ui-primary')
        ->toContain('h-8')
        ->not->toContain('border-ui-border');
});

it('exposes no modal semantics and leaves the page interactive', function (): void {
    $html = Blade::render('<div><ui:popover>
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover><button id="behind" type="button">Behind</button></div>');

    expect($html)->not->toContain('aria-modal')
        ->not->toContain('inert')
        ->not->toContain('x-trap')
        ->toContain('<button id="behind" type="button">Behind</button>');
});

it('dismisses on escape and on an outside click by default', function (): void {
    $html = Blade::render('<ui:popover>
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-floating.js');

    expect($html)->toContain('\u0022dismissible\u0022:true')
        ->and($script)->toContain("event.key === 'Escape'")
        ->toContain("document.addEventListener('click'")
        ->toContain('root.contains(event.target)');
});

it('keeps a non-dismissible popover open on outside click but not on escape', function (): void {
    $html = Blade::render('<ui:popover :dismissible="false">
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-floating.js');

    expect($html)->toContain('\u0022dismissible\u0022:false')
        ->and($script)->toContain('dismissible && !root.contains(event.target)')
        ->and($script)->toMatch("/if \(event\.key === 'Escape'\) \{\s*self\.close\(\)/");
});

it('keeps the controls inside the panel focusable and operable', function (): void {
    $html = Blade::render('<ui:popover>
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        <button type="button">Apply</button>
        <a href="/inbox">Inbox</a>
    </ui:popover>');

    $panel = popoverPanelNode($html, popoverPanelId($html));

    expect($panel)->not->toBeNull();

    $markup = (string) $panel?->ownerDocument?->saveHTML($panel);

    expect($markup)->toContain('<button type="button">Apply</button>')
        ->toContain('<a href="/inbox">Inbox</a>')
        ->not->toContain('tabindex');
});

it('anchors the panel inside the relative trigger container', function (): void {
    $html = Blade::render('<ui:popover>
        <x-slot:trigger><ui:popover.trigger>Filters</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    $panel = popoverPanelNode($html, popoverPanelId($html));

    expect($panel?->parentNode instanceof DOMElement ? $panel->parentNode->getAttribute('class') : '')
        ->toContain('relative');
});

it('gives every position and align combination its own placement', function (): void {
    $placements = [];

    foreach (['top', 'right', 'bottom', 'left'] as $position) {
        foreach (['center', 'start', 'end'] as $align) {
            $placements[$position.'-'.$align] = popoverPanelClasses(Blade::render('<ui:popover position="'.$position.'" align="'.$align.'">
                <x-slot:trigger><ui:popover.trigger>Trigger</ui:popover.trigger></x-slot:trigger>
                Body
            </ui:popover>'));
        }
    }

    expect($placements)->toHaveCount(12)
        ->and(array_unique($placements))->toHaveCount(12)
        ->and($placements['bottom-start'])->toContain('top-full')
        ->toContain('left-0')
        ->and($placements['top-end'])->toContain('bottom-full')
        ->toContain('right-0');
});

it('defaults to the bottom start placement', function (): void {
    $default = popoverPanelClasses(Blade::render('<ui:popover>
        <x-slot:trigger><ui:popover.trigger>Trigger</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>'));

    $explicit = popoverPanelClasses(Blade::render('<ui:popover position="bottom" align="start">
        <x-slot:trigger><ui:popover.trigger>Trigger</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>'));

    expect($default)->toBe($explicit)
        ->toContain('top-full')
        ->toContain('left-0');
});

it('offsets the panel by the gap in the direction it faces', function (): void {
    $bottom = Blade::render('<ui:popover gap="8">
        <x-slot:trigger><ui:popover.trigger>Trigger</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    $top = Blade::render('<ui:popover position="top" gap="12">
        <x-slot:trigger><ui:popover.trigger>Trigger</ui:popover.trigger></x-slot:trigger>
        Body
    </ui:popover>');

    expect($bottom)->toContain('margin-top: 8px')
        ->and($top)->toContain('margin-bottom: 12px');
});
