<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function uiLabelOpenTag(string $html): string
{
    preg_match('/<label\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

it('renders a label tied to the control id', function (): void {
    $html = (string) Blade::render('<ui:label for="email">Email</ui:label>');

    expect(uiLabelOpenTag($html))
        ->toStartWith('<label')
        ->toContain('for="email"')
        ->and($html)->toContain('Email');
});

it('shows the translated required indicator', function (): void {
    $html = (string) Blade::render('<ui:label for="email" required>Email</ui:label>');

    expect($html)->toContain(__('ui::messages.required'));
});

it('uses the badge text as the required marker when provided', function (): void {
    $html = (string) Blade::render('<ui:label for="email" required badge="New">Email</ui:label>');

    expect($html)
        ->toContain('New')
        ->not->toContain(__('ui::messages.required'));
});

it('renders a badge without a required marker', function (): void {
    $html = (string) Blade::render('<ui:label for="email" badge="New">Email</ui:label>');

    expect($html)
        ->toContain('New')
        ->not->toContain(__('ui::messages.required'));
});

it('renders the trailing slot after the label text', function (): void {
    $html = (string) Blade::render(
        '<ui:label for="email">Email<x-slot:trailing>Optional</x-slot:trailing></ui:label>',
    );

    expect($html)->toContain('Optional');
    expect(strpos($html, 'Email'))->toBeLessThan(strpos($html, 'Optional'));
});
