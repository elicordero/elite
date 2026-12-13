<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function uiPasswordXPath(string $html): DOMXPath
{
    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOERROR);

    return new DOMXPath($document);
}

it('renders a visibility toggle for a viewable password input', function (): void {
    $html = (string) Blade::render('<eli:input type="password" viewable name="secret" />');
    $xpath = uiPasswordXPath($html);

    expect($xpath->query('//button[@type="button"]')->length)->toBe(1)
        ->and($xpath->query('//button[@aria-pressed]')->length)->toBe(1)
        ->and($xpath->query('//input[@type="password"]')->length)->toBe(1)
        ->and($html)->toContain('x-on:click="toggle()"');
});

it('does not render the toggle for a non-password input', function (): void {
    $xpath = uiPasswordXPath((string) Blade::render('<eli:input type="email" viewable name="email" />'));

    expect($xpath->query('//button[@aria-pressed]')->length)->toBe(0);
});

it('does not render the toggle unless it is opted into', function (): void {
    $html = (string) Blade::render('<eli:input type="password" name="secret" />');

    expect($html)->not->toContain('aria-pressed');
});

it('switches the input type in the browser instead of posting', function (): void {
    $html = (string) Blade::render('<eli:input type="password" viewable name="secret" />');

    expect($html)->toContain("x-bind:type=\"shown ? 'text' : 'password'\"")
        ->toContain('x-data="uiPassword()"')
        ->and(substr_count($html, 'x-on:click="toggle()"'))->toBe(1);
});

it('labels the toggle in both locales', function (): void {
    expect(__('ui::messages.show_password'))->toBe('Show password')
        ->and(__('ui::messages.hide_password'))->toBe('Hide password');

    app()->setLocale('es');

    expect(__('ui::messages.show_password'))->toBe('Mostrar contraseña')
        ->and(__('ui::messages.hide_password'))->toBe('Ocultar contraseña');
});

it('registers the password widget once and never touches Alpine startup', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-password.js');

    expect(substr_count($script, "Ui.register('uiPassword'"))->toBe(1)
        ->and($script)
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->toContain('shown');
});

it('keeps the toggle reachable by keyboard', function (): void {
    $xpath = uiPasswordXPath((string) Blade::render('<eli:input type="password" viewable name="secret" label="Password" />'));

    $button = $xpath->query('//button[@type="button"]')->item(0);

    expect($button)->toBeInstanceOf(DOMElement::class)
        ->and($button?->getAttribute('class'))->toContain('focus-visible:ring-2');
});
