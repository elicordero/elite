<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function uiAlertRootTag(string $html): string
{
    preg_match('/<div\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function uiAlertClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', uiAlertRootTag($html), $matches);

    return $matches[1] ?? '';
}

it('pairs each variant with its own background and foreground tokens', function (): void {
    $pairs = [
        'secondary' => ['border-ui-border', 'bg-ui-muted', 'text-ui-foreground'],
        'success' => ['border-ui-success/40', 'bg-ui-success/10', 'text-ui-foreground'],
        'warning' => ['border-ui-warning/40', 'bg-ui-warning/10', 'text-ui-foreground'],
        'danger' => ['border-ui-destructive/40', 'bg-ui-destructive/10', 'text-ui-foreground'],
        'info' => ['border-ui-info/40', 'bg-ui-info/10', 'text-ui-foreground'],
    ];

    foreach ($pairs as $variant => [$border, $background, $foreground]) {
        $classes = uiAlertClasses(Blade::render('<ui:alert variant="'.$variant.'">Body</ui:alert>'));

        expect($classes)
            ->toContain($border)
            ->toContain($background)
            ->toContain($foreground);
    }
});

it('defaults to the secondary token pair', function (): void {
    $default = uiAlertClasses(Blade::render('<ui:alert>Body</ui:alert>'));

    expect($default)
        ->toBe(uiAlertClasses(Blade::render('<ui:alert variant="secondary">Body</ui:alert>')))
        ->toContain('bg-ui-muted');
});

it('exposes the alert role for danger', function (): void {
    $tag = uiAlertRootTag(Blade::render('<ui:alert variant="danger">Body</ui:alert>'));

    expect($tag)
        ->toContain('role="alert"')
        ->toContain('aria-labelledby=');
});

it('exposes the status role for every non-urgent variant', function (): void {
    foreach (['secondary', 'success', 'warning', 'info'] as $variant) {
        $tag = uiAlertRootTag(Blade::render('<ui:alert variant="'.$variant.'">Body</ui:alert>'));

        expect($tag)
            ->toContain('role="status"')
            ->not->toContain('role="alert"');
    }
});

it('renders the heading before the body and names the region with the heading id', function (): void {
    $html = Blade::render('<ui:alert heading="Heads up">Body text</ui:alert>');

    preg_match('/aria-labelledby="([^"]+)"/', $html, $label);

    expect($label[1] ?? null)->not->toBeNull()
        ->and($html)->toContain('id="'.$label[1].'"')
        ->and(strpos($html, 'Heads up'))->toBeLessThan(strpos($html, 'Body text'));

    expect(strpos($html, 'id="'.$label[1].'"'))->toBeLessThan(strpos($html, 'Heads up'));
});

it('renders the body only when no heading is supplied', function (): void {
    $html = Blade::render('<ui:alert>Body only</ui:alert>');

    preg_match('/aria-labelledby="([^"]+)"/', $html, $label);

    expect($html)
        ->toContain('Body only')
        ->not->toContain('ui-alert-heading')
        ->toContain('id="'.$label[1].'"')
        ->and(strpos($html, 'id="'.$label[1].'"'))->toBeLessThan(strpos($html, 'Body only'));
});

it('renders caller actions at the end of the alert region', function (): void {
    $html = Blade::render('<ui:alert>Body<x-slot:actions><button data-action="dismiss">Dismiss</button></x-slot:actions></ui:alert>');

    expect($html)->toContain('data-action="dismiss"')
        ->and(strpos($html, 'Body'))->toBeLessThan(strpos($html, 'data-action="dismiss"'));
});

it('holds no dismissal state or built-in dismiss control', function (): void {
    $html = Blade::render('<ui:alert>Body</ui:alert>');

    expect($html)
        ->not->toContain('x-data')
        ->not->toContain('wire:')
        ->not->toContain('Dismiss')
        ->not->toContain(__('ui::messages.close'))
        ->not->toContain('hidden');
});

it('removes the block framing in inline mode', function (): void {
    $default = uiAlertClasses(Blade::render('<ui:alert>Body</ui:alert>'));
    $inline = uiAlertClasses(Blade::render('<ui:alert inline>Body</ui:alert>'));

    expect($inline)
        ->not->toBe($default)
        ->toContain('inline-flex')
        ->not->toContain('px-4')
        ->not->toContain('py-3')
        ->not->toContain('rounded-[var(--ui-radius-md)]')
        ->not->toContain('border-ui-border');

    expect(preg_split('/\s+/', $inline))->not->toContain('border');
});

it('hides a provided icon from assistive technology', function (): void {
    $html = Blade::render('<ui:alert icon="settings">Body</ui:alert>');

    preg_match('/<svg\b[^>]*>/', $html, $matches);

    expect($matches[0] ?? '')
        ->toContain('aria-hidden="true"')
        ->not->toContain('aria-label')
        ->not->toContain('role="img"');
});
