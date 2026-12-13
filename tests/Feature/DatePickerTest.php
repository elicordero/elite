<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function datePickerXPath(string $html): DOMXPath
{
    libxml_use_internal_errors(true);

    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html);

    libxml_clear_errors();

    return new DOMXPath($document);
}

function datePickerPanelId(string $html): string
{
    preg_match('/id="(ui-popover-[^"]+)"/', $html, $matches);

    return $matches[1] ?? '';
}

/**
 * @return list<array{date: string, disabled: string, selected: string}>
 */
function datePickerDays(string $html): array
{
    $days = [];

    foreach (datePickerXPath($html)->query('//button[@data-date]') as $node) {
        $days[] = [
            'date' => $node->getAttribute('data-date'),
            'disabled' => $node->getAttribute('aria-disabled'),
            'selected' => $node->getAttribute('aria-selected'),
        ];
    }

    return $days;
}

function datePickerDay(string $html, string $date): array
{
    foreach (datePickerDays($html) as $day) {
        if ($day['date'] === $date) {
            return $day;
        }
    }

    return ['date' => '', 'disabled' => '', 'selected' => ''];
}

it('composes a read-only input, a trigger and the calendar inside a popover', function (): void {
    $html = Blade::render('<ui:date-picker value="2026-07-15" name="birthday" label="Birthday" description="Pick a day" />');
    $xpath = datePickerXPath($html);

    $input = $xpath->query('//input')->item(0);
    $id = $input instanceof DOMElement ? $input->getAttribute('id') : '';
    $panelId = datePickerPanelId($html);

    expect($input)->toBeInstanceOf(DOMElement::class)
        ->and($input instanceof DOMElement && $input->hasAttribute('readonly'))->toBeTrue()
        ->and($input instanceof DOMElement ? $input->getAttribute('type') : '')->toBe('text')
        ->and($xpath->query('//button[@aria-label="Choose a date"]')->length)->toBe(1)
        ->and($panelId)->toStartWith('ui-popover-')
        ->and($xpath->query('//*[@id="'.$panelId.'"]//table')->length)->toBe(1)
        ->and($xpath->query('//label[@for="'.$id.'"]')->length)->toBe(1)
        ->and($xpath->query('//*[@id="'.$id.'-description"]')->length)->toBe(1);
});

it('shows the bound value in the input and selects it in the calendar', function (): void {
    $html = Blade::render('<ui:date-picker value="2026-07-15" name="birthday" />');

    $input = datePickerXPath($html)->query('//input')->item(0);

    expect($input instanceof DOMElement ? $input->getAttribute('value') : '')->toBe('2026-07-15')
        ->and($input instanceof DOMElement ? $input->getAttribute('name') : '')->toBe('birthday')
        ->and(datePickerDay($html, '2026-07-15')['selected'])->toBe('true');
});

it('updates the input and closes the popover when a day is selected', function (): void {
    $html = Blade::render('<ui:date-picker value="2026-07-15" />');
    $calendar = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-calendar.js');
    $floating = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-floating.js');

    expect($html)->toContain('x-on:ui-calendar-select')
        ->toContain('$refs.datePickerInput.value = $event.detail.date')
        ->toContain('close()')
        ->and($calendar)->toContain("'ui-calendar-select'")
        ->and($floating)->toContain('close: function ()');
});

it('keeps the input read-only so typing cannot invent a value', function (): void {
    $html = Blade::render('<ui:date-picker value="2026-07-15" />');
    $input = datePickerXPath($html)->query('//input')->item(0);

    expect($input instanceof DOMElement && $input->hasAttribute('readonly'))->toBeTrue()
        ->and($html)->not->toContain('type="date"');
});

it('marks the popover non-modal so focus is never trapped', function (): void {
    $html = Blade::render('<ui:date-picker value="2026-07-15" />');

    expect($html)->toContain('aria-expanded="false"')
        ->toContain('x-bind:aria-controls="panelId"')
        ->not->toContain('aria-modal')
        ->not->toContain('x-trap')
        ->not->toContain('inert');
});

it('passes min and max through to the calendar', function (): void {
    $html = Blade::render('<ui:date-picker value="2026-07-15" min="2026-07-10" max="2026-07-20" />');

    expect(datePickerDay($html, '2026-07-09')['disabled'])->toBe('true')
        ->and(datePickerDay($html, '2026-07-21')['disabled'])->toBe('true')
        ->and(datePickerDay($html, '2026-07-15')['disabled'])->toBe('');
});

it('passes unavailable dates through to the calendar', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:date-picker value="2026-07-15" :unavailable="['2026-07-04']" />
        BLADE);

    expect(datePickerDay($html, '2026-07-04')['disabled'])->toBe('true');
});
