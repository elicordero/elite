<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function separatorTag(string $html): string
{
    preg_match('/<div\b[^>]*role="separator"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function separatorClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', separatorTag($html), $matches);

    return $matches[1] ?? '';
}

it('renders a horizontal line by default', function (): void {
    $html = Blade::render('<ui:separator />');

    expect(separatorTag($html))
        ->toContain('role="separator"')
        ->toContain('aria-orientation="horizontal"')
        ->and(separatorClasses($html))
        ->toContain('h-px')
        ->toContain('w-full');
});

it('renders the vertical treatment spanning its container height', function (): void {
    $html = Blade::render('<div class="flex h-10"><ui:separator orientation="vertical" /></div>');

    expect(separatorTag($html))
        ->toContain('aria-orientation="vertical"')
        ->and(separatorClasses($html))
        ->toContain('h-full')
        ->toContain('w-px');
});

it('splits the line around a centered label', function (): void {
    $html = Blade::render('<ui:separator><x-slot:label>or</x-slot:label></ui:separator>');

    expect(substr_count($html, 'h-px flex-1'))->toBe(2)
        ->and(strpos($html, 'h-px flex-1'))->toBeLessThan(strpos($html, '>or<'))
        ->and(strpos($html, '>or<'))->toBeLessThan(strrpos($html, 'h-px flex-1'));
});

it('keeps the line continuous without a label and renders no empty label node', function (): void {
    $html = Blade::render('<ui:separator />');

    expect(substr_count($html, 'h-px'))->toBe(1)
        ->and($html)->not->toContain('text-ui-muted-foreground');
});

it('uses one consistent separator role across both orientations', function (): void {
    $horizontal = Blade::render('<ui:separator />');
    $vertical = Blade::render('<ui:separator orientation="vertical" />');

    foreach ([$horizontal, $vertical] as $html) {
        expect(substr_count($html, 'role="separator"'))->toBe(1)
            ->and($html)->not->toContain('role="none"');
    }
});
