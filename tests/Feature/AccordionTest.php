<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function accordionTag(string $html, string $tag, int $index = 0): string
{
    preg_match_all('/<'.$tag.'\b[^>]*>/', $html, $matches);

    return $matches[0][$index] ?? '';
}

function accordionItems(string $attributes = ''): string
{
    return Blade::render(<<<BLADE
        <ui:accordion{$attributes}>
            <ui:accordion.item heading="Shipping">Ships in two days.</ui:accordion.item>
            <ui:accordion.item heading="Returns">Thirty days.</ui:accordion.item>
        </ui:accordion>
        BLADE);
}

it('renders each item as a native details element with a summary heading', function (): void {
    $html = accordionItems();

    expect(substr_count($html, '<details'))->toBe(2)
        ->and(substr_count($html, '<summary'))->toBe(2)
        ->and($html)->toContain('<span class="ui-accordion-heading">Shipping</span>')
        ->toContain('Ships in two days.')
        ->and(accordionTag($html, 'details', 0))->toContain('border-b border-ui-border');
});

it('exposes the expansion state in the markup', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:accordion>
            <ui:accordion.item heading="Open" expanded>Body</ui:accordion.item>
            <ui:accordion.item heading="Closed">Body</ui:accordion.item>
        </ui:accordion>
        BLADE);

    expect(accordionTag($html, 'details', 0))->toContain('open')
        ->and(accordionTag($html, 'details', 0))->not->toMatch('/\bopen=""/')
        ->and(accordionTag($html, 'details', 1))->not->toMatch('/\bopen\b/');
});

it('honours the initial expanded prop', function (): void {
    $html = Blade::render('<ui:accordion.item heading="Open" expanded>Body</ui:accordion.item>');

    expect(accordionTag($html, 'details'))->toMatch('/\bopen\b/');
});

it('shares one name attribute across items when exclusive', function (): void {
    $exclusive = accordionItems(' exclusive');

    expect(accordionTag($exclusive, 'details', 0))->toContain('name="ui-accordion"')
        ->and(accordionTag($exclusive, 'details', 1))->toContain('name="ui-accordion"');
});

it('allows a scoped group name for two exclusive accordions on one page', function (): void {
    $html = accordionItems(' exclusive group="preferences"');

    expect(accordionTag($html, 'details', 0))->toContain('name="preferences"')
        ->and(accordionTag($html, 'details', 1))->toContain('name="preferences"');
});

it('leaves items independent without exclusive', function (): void {
    $html = accordionItems();

    expect(accordionTag($html, 'details', 0))->not->toContain('name=')
        ->and(accordionTag($html, 'details', 1))->not->toContain('name=');
});

it('makes a disabled item non-interactive and never expanded', function (): void {
    $html = Blade::render('<ui:accordion.item heading="Locked" expanded disabled>Body</ui:accordion.item>');

    $details = accordionTag($html, 'details');
    $summary = accordionTag($html, 'summary');

    expect($details)->not->toMatch('/\bopen\b/')
        ->and($summary)->toContain('pointer-events-none')
        ->toContain('aria-disabled="true"')
        ->toContain('tabindex="-1"');
});

it('toggles on Enter and Space through native disclosure behaviour', function (): void {
    // Browser-owned: details/summary are native disclosures, so the package
    // ships no keydown handler and the markup only has to be a details/summary
    // pair with no scripted override.
    $html = Blade::render('<ui:accordion.item heading="Keyboard">Body</ui:accordion.item>');

    expect($html)->toMatch('/<details\b[^>]*>\s*<summary\b/')
        ->not->toContain('x-on:keydown')
        ->not->toContain('wire:keydown');
});
