<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * The overlays split their motion contract in two: native dialogs let the
 * browser own the timing through CSS, anchored panels get classes from their
 * placement. These tests cover the markup and the stylesheet, not the browser.
 */
function overlayMotionView(string $name): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/'.$name.'.blade.php');
}

function overlayMotionSource(string $file): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/'.$file);
}

function overlayMotionStyles(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/css/components.css');
}

it('tells every edge surface which edge it slides from', function (): void {
    foreach (array_keys((array) config('ui.variants.sheet.positions')) as $position) {
        expect(Blade::render('<ui:sheet name="filters" position="'.$position.'">Body</ui:sheet>'))
            ->toContain('data-position="'.$position.'"');
    }

    expect(Blade::render('<ui:drawer name="cart">Body</ui:drawer>'))
        ->toContain('data-position="bottom"');
});

it('leaves the centred dialog without an edge to slide from', function (): void {
    $html = Blade::render('<ui:dialog name="edit">Body</ui:dialog>');

    expect($html)->not->toContain('data-position')
        ->and(overlayMotionView('dialog'))->not->toContain('data-position');
});

it('keeps no animated overlay class on the native dialog surfaces', function (): void {
    $rendered = [
        Blade::render('<ui:dialog name="edit">Body</ui:dialog>'),
        Blade::render('<ui:sheet name="filters">Body</ui:sheet>'),
        Blade::render('<ui:drawer name="cart">Body</ui:drawer>'),
    ];

    foreach ($rendered as $html) {
        expect($html)->not->toContain('ui-overlay-enter')
            ->not->toContain('ui-overlay-exit');
    }

    foreach (['dialog', 'sheet', 'drawer'] as $name) {
        expect(overlayMotionView($name))
            ->not->toContain('ui-overlay-enter')
            ->not->toContain('ui-overlay-exit');
    }
});

it('animates every anchored panel from the placement edge next to its trigger', function (): void {
    $panels = [
        'dropdown' => fn (string $position): string => Blade::render('<ui:dropdown position="'.$position.'">Body</ui:dropdown>'),
        'popover' => fn (string $position): string => Blade::render('<ui:popover position="'.$position.'">Body</ui:popover>'),
        'tooltip' => fn (string $position): string => Blade::render('<ui:tooltip content="Hint" position="'.$position.'">Trigger</ui:tooltip>'),
    ];

    // A panel below its trigger grows downward, so it starts above and settles.
    $directions = ['top' => 'bottom', 'right' => 'left', 'bottom' => 'top', 'left' => 'right'];

    foreach ($panels as $panel => $render) {
        foreach ($directions as $position => $direction) {
            expect($render($position))
                ->toContain('x-transition:enter="ui-slide-in-'.$direction.' ')
                ->toContain('x-transition:leave="ui-slide-out-'.$direction.' ')
                ->toContain('motion-reduce:transition-none')
                ->toContain('motion-reduce:animate-none');
        }
    }
});

it('keeps the opposite-edge mapping in the menu widget', function (): void {
    $source = overlayMotionSource('ui-menu.js');

    expect($source)->toContain('directionClass')
        ->toMatch("/bottom: \['ui-slide-in-top', 'ui-slide-out-top'\]/")
        ->toMatch("/right: \['ui-slide-in-left', 'ui-slide-out-left'\]/");
});

it('keeps the opposite-edge mapping in the floating widgets', function (): void {
    $source = overlayMotionSource('ui-floating.js');

    expect($source)->toContain('directionClass')
        ->toMatch("/bottom: \['ui-slide-in-top', 'ui-slide-out-top'\]/")
        ->toMatch("/right: \['ui-slide-in-left', 'ui-slide-out-left'\]/");
});

it('resolves the anchored panel direction from its placement inside the widgets', function (): void {
    foreach (['ui-menu.js', 'ui-floating.js'] as $file) {
        $source = overlayMotionSource($file);

        expect($source)->toContain('directionClass');

        foreach (['top', 'right', 'bottom', 'left'] as $direction) {
            expect($source)
                ->toContain('ui-slide-in-'.$direction)
                ->toContain('ui-slide-out-'.$direction);
        }
    }
});

it('declares the dialog and backdrop motion as discrete CSS transitions', function (): void {
    $css = overlayMotionStyles();

    expect($css)->toMatch('/dialog\.ui-surface\s*\{[^}]*allow-discrete/')
        ->toMatch('/dialog\.ui-surface::backdrop\s*\{[^}]*transition:\s*opacity/')
        ->toMatch('/@starting-style\s*\{\s*dialog\.ui-surface/');

    foreach (['top', 'right', 'bottom', 'left'] as $edge) {
        expect($css)->toContain("dialog.ui-surface[data-position='".$edge."']");
    }
});
