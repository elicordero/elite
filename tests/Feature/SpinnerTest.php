<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function uiSpinnerRootTag(string $html): string
{
    preg_match('/<span\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function uiSpinnerVisualTag(string $html): string
{
    preg_match('/<span\b[^>]*aria-hidden="true"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function uiSpinnerVisualClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', uiSpinnerVisualTag($html), $matches);

    return $matches[1] ?? '';
}

it('exposes a polite status using the translated loading label', function (): void {
    $html = Blade::render('<ui:spinner />');

    expect(uiSpinnerRootTag($html))
        ->toContain('role="status"')
        ->toContain('aria-live="polite"');

    expect($html)->toContain(__('ui::messages.loading'));
});

it('uses the Spanish loading string when the locale is Spanish', function (): void {
    app()->setLocale('es');

    $html = Blade::render('<ui:spinner />');

    expect(__('ui::messages.loading'))->toBe('Cargando...')
        ->and($html)->toContain('Cargando...');
});

it('lets a caller label replace the default', function (): void {
    $html = Blade::render('<ui:spinner label="Saving" />');

    expect($html)
        ->toContain('Saving')
        ->not->toContain(__('ui::messages.loading'));
});

it('maps each size to a pairwise distinct dimension', function (): void {
    $sizes = ['xs' => 'size-3', 'sm' => 'size-4', 'base' => 'size-5', 'lg' => 'size-6'];
    $classes = [];

    foreach ($sizes as $size => $token) {
        $classes[$size] = uiSpinnerVisualClasses(Blade::render('<ui:spinner size="'.$size.'" />'));

        expect($classes[$size])->toContain($token);
    }

    expect(array_unique(array_values($classes)))->toHaveCount(4);
});

it('defaults to the configured base size', function (): void {
    expect(uiSpinnerVisualClasses(Blade::render('<ui:spinner />')))
        ->toBe(uiSpinnerVisualClasses(Blade::render('<ui:spinner size="base" />')))
        ->toContain('size-5');
});

it('neutralizes the rotation under reduced motion while keeping the status label', function (): void {
    $html = Blade::render('<ui:spinner />');

    expect(uiSpinnerVisualTag($html))
        ->toContain('animate-spin')
        ->toContain('motion-reduce:animate-none')
        ->and($html)->toContain('sr-only')
        ->toContain(__('ui::messages.loading'));
});
