<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function sheetSurfaceTag(string $html): string
{
    preg_match('/<dialog\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function sheetSurfaceClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', sheetSurfaceTag($html), $matches);

    return $matches[1] ?? '';
}

it('renders the sheet as a native modal dialog', function (): void {
    $html = Blade::render('<ui:sheet name="filters">Body</ui:sheet>');
    $tag = sheetSurfaceTag($html);

    expect($html)->toContain('</dialog>')
        ->and($tag)->toContain('wire:ignore')
        ->toContain('aria-modal="true"')
        ->not->toMatch('/\sopen(?:\s|=|>)/');
});

it('anchors each sheet position to its own edge', function (): void {
    foreach ((array) config('ui.variants.sheet.positions') as $position => $tokens) {
        $html = Blade::render('<ui:sheet name="filters" position="'.$position.'">Body</ui:sheet>');

        expect(sheetSurfaceClasses($html))->toContain($tokens)
            ->and(sheetSurfaceTag($html))->toContain('data-position="'.$position.'"');
    }
});

it('defaults the sheet position to the right edge', function (): void {
    expect(sheetSurfaceClasses(Blade::render('<ui:sheet name="filters">Body</ui:sheet>')))
        ->toBe(sheetSurfaceClasses(Blade::render('<ui:sheet name="filters" position="right">Body</ui:sheet>')))
        ->toContain((string) config('ui.variants.sheet.positions.right'));
});

it('gives every sheet size a distinct width', function (): void {
    $rendered = [];

    foreach ((array) config('ui.variants.sheet.sizes') as $size => $tokens) {
        $classes = sheetSurfaceClasses(Blade::render('<ui:sheet name="filters" size="'.$size.'">Body</ui:sheet>'));

        expect($classes)->toContain($tokens);

        $rendered[$size] = $classes;
    }

    expect($rendered)->toHaveCount(4)
        ->and(array_unique($rendered))->toHaveCount(4);
});

it('reuses the dialog dismissal contract on sheet and drawer', function (): void {
    $sheet = Blade::render('<ui:sheet name="filters" :dismissible="false" :escapable="false" :closable="false">Body</ui:sheet>');
    $drawer = Blade::render('<ui:drawer name="cart" :dismissible="false" :escapable="false" :closable="false">Body</ui:drawer>');

    foreach ([$sheet, $drawer] as $html) {
        expect($html)->toContain('uiDialog(')
            ->toContain('dismissible: false')
            ->toContain('escapable: false')
            ->not->toContain('aria-label="'.__('ui::messages.close').'"');
    }
});

it('sits the drawer at the bottom edge with a handle by default', function (): void {
    $html = Blade::render('<ui:drawer name="cart">Body</ui:drawer>');

    expect(sheetSurfaceClasses($html))
        ->toContain('mt-auto')
        ->toContain((string) config('ui.variants.drawer.base'));

    expect($html)->toContain('ui-drawer-handle')
        ->toContain((string) config('ui.variants.drawer.handle'))
        ->toContain('aria-hidden="true"');
});

it('removes the drawer handle on request', function (): void {
    $html = Blade::render('<ui:drawer name="cart" :handle="false">Body</ui:drawer>');

    expect($html)->not->toContain('ui-drawer-handle')
        ->and(sheetSurfaceClasses($html))->toContain('mt-auto');
});

it('gives every drawer size a distinct height', function (): void {
    $rendered = [];

    foreach ((array) config('ui.variants.drawer.sizes') as $size => $tokens) {
        $classes = sheetSurfaceClasses(Blade::render('<ui:drawer name="cart" size="'.$size.'">Body</ui:drawer>'));

        expect($classes)->toContain($tokens);

        $rendered[$size] = $classes;
    }

    expect($rendered)->toHaveCount(3)
        ->and(array_unique($rendered))->toHaveCount(3);
});

it('ships no drag gesture for the drawer', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($script)->not->toContain('pointerdown')
        ->not->toContain('pointermove')
        ->not->toContain('touchstart')
        ->not->toContain('touchmove');
});
