<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * The switch moves its thumb with `peer-checked:`, which only matches
 * *siblings* of the input. The thumb being a descendant of the track was the
 * original bug: the track changed colour and the thumb never moved.
 */
function uiSwitchXPath(string $html): DOMXPath
{
    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOERROR);

    return new DOMXPath($document);
}

it('keeps the track and the thumb as siblings of the input', function (): void {
    $xpath = uiSwitchXPath((string) Blade::render('<eli:switch name="notify" label="Notify" />'));

    $input = $xpath->query('//input[@role="switch"]')->item(0);

    expect($input)->toBeInstanceOf(DOMElement::class);

    $siblings = $xpath->query('following-sibling::*', $input);

    $marks = [];

    foreach ($siblings as $sibling) {
        $marks[] = $sibling instanceof DOMElement ? $sibling->getAttribute('data-ui-switch-track').$sibling->getAttribute('data-ui-switch-thumb') : '';
    }

    expect($xpath->query('//input[@role="switch"]/following-sibling::*[@data-ui-switch-track]')->length)->toBe(1)
        ->and($xpath->query('//input[@role="switch"]/following-sibling::*[@data-ui-switch-thumb]')->length)->toBe(1)
        ->and($xpath->query('//*[@data-ui-switch-track]//*[@data-ui-switch-thumb]')->length)->toBe(0);
});

it('moves the thumb only on the checked state', function (): void {
    $thumb = (string) config('ui.variants.switch.thumb');
    $track = (string) config('ui.variants.switch.track');

    expect($thumb)->toContain('peer-checked:translate-x-4')
        ->and($track)->toContain('peer-checked:bg-ui-primary')
        ->and($thumb)->not->toContain('peer-checked:bg-');
});

it('renders a switch the browser can toggle', function (): void {
    $xpath = uiSwitchXPath((string) Blade::render('<eli:switch name="notify" label="Notify" checked />'));

    $input = $xpath->query('//input[@role="switch"]')->item(0);

    expect($input)->toBeInstanceOf(DOMElement::class)
        ->and($input?->getAttribute('type'))->toBe('checkbox')
        ->and($input?->hasAttribute('checked'))->toBeTrue()
        ->and($xpath->query('//label[@for="notify"]')->length)->toBe(1);
});
