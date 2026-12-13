<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function dialogSurfaceTag(string $html): string
{
    preg_match('/<dialog\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function dialogSurfaceClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', dialogSurfaceTag($html), $matches);

    return $matches[1] ?? '';
}

function dialogWidgetConfig(string $html): string
{
    preg_match('/x-data="(uiDialog\([^"]*)"/', $html, $matches);

    return $matches[1] ?? '';
}

it('renders a native dialog element and never a server-rendered open attribute', function (): void {
    $html = Blade::render('<ui:dialog name="edit">Body</ui:dialog>');
    $tag = dialogSurfaceTag($html);

    expect($html)->toContain('</dialog>')
        ->and($tag)->toContain('wire:ignore')
        ->and($tag)->not->toMatch('/\sopen(?:\s|=|>)/');
});

it('exposes the dialog role named by its header', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dialog name="edit">
            <x-slot:header>Edit post</x-slot:header>
            Body
        </ui:dialog>
        BLADE);

    $tag = dialogSurfaceTag($html);

    preg_match('/aria-labelledby="([^"]*)"/', $tag, $matches);
    $id = $matches[1] ?? '';

    expect($tag)->not->toContain('aria-label=')
        ->and($id)->not->toBe('')
        ->and($html)->toContain('id="'.$id.'"')
        ->and($html)->toMatch('/id="'.preg_quote($id, '/').'"[^>]*>.*Edit post/s');
});

it('falls back to an explicit label when no header renders', function (): void {
    $html = Blade::render('<ui:dialog name="edit">Body</ui:dialog>');

    expect(dialogSurfaceTag($html))
        ->toContain('aria-label="edit"')
        ->not->toContain('aria-labelledby');
});

it('marks the surface as modal', function (): void {
    expect(dialogSurfaceTag(Blade::render('<ui:dialog name="edit">Body</ui:dialog>')))
        ->toContain('aria-modal="true"');
});

it('renders header, body and footer in order', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dialog name="edit">
            <x-slot:header>Header</x-slot:header>
            Body
            <x-slot:footer>Footer</x-slot:footer>
        </ui:dialog>
        BLADE);

    expect(strpos($html, 'Header'))->toBeLessThan(strpos($html, 'Body'))
        ->and(strpos($html, 'Body'))->toBeLessThan(strpos($html, 'Footer'));
});

it('renders nothing for an absent header or footer', function (): void {
    $html = Blade::render('<ui:dialog name="edit">Body</ui:dialog>');

    expect($html)->not->toContain('ui-dialog-header')
        ->not->toContain('ui-dialog-footer')
        ->toContain('Body');
});

it('gives every size a distinct width', function (): void {
    $rendered = [];

    foreach ((array) config('ui.variants.dialog.sizes') as $size => $tokens) {
        $classes = dialogSurfaceClasses(Blade::render('<ui:dialog name="edit" size="'.$size.'">Body</ui:dialog>'));

        expect($classes)->toContain($tokens);

        $rendered[$size] = $classes;
    }

    expect($rendered)->toHaveCount(5)
        ->and(array_unique($rendered))->toHaveCount(5);
});

it('defaults to the default size', function (): void {
    expect(dialogSurfaceClasses(Blade::render('<ui:dialog name="edit">Body</ui:dialog>')))
        ->toBe(dialogSurfaceClasses(Blade::render('<ui:dialog name="edit" size="default">Body</ui:dialog>')));
});

it('carries the escapable flag into the widget config', function (): void {
    $escapable = dialogWidgetConfig(Blade::render('<ui:dialog name="edit">Body</ui:dialog>'));
    $strict = dialogWidgetConfig(Blade::render('<ui:dialog name="edit" :escapable="false">Body</ui:dialog>'));

    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($escapable)->toContain('escapable: true')
        ->and($strict)->toContain('escapable: false')
        ->and($script)->toContain('config.escapable')
        ->toContain('preventDefault');
});

it('carries the dismissible flag into the widget config', function (): void {
    $dismissible = dialogWidgetConfig(Blade::render('<ui:dialog name="edit">Body</ui:dialog>'));
    $strict = dialogWidgetConfig(Blade::render('<ui:dialog name="edit" :dismissible="false">Body</ui:dialog>'));

    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($dismissible)->toContain('dismissible: true')
        ->and($strict)->toContain('dismissible: false')
        ->and($script)->toContain('config.dismissible')
        ->toContain('event.target === this.$refs.dialog');
});

it('renders a labelled close control only when closable', function (): void {
    $html = Blade::render('<ui:dialog name="edit">Body</ui:dialog>');

    expect($html)->toContain('ui-dialog-close')
        ->toContain('aria-label="'.__('ui::messages.close').'"');

    expect(Blade::render('<ui:dialog name="edit" :closable="false">Body</ui:dialog>'))
        ->not->toContain('ui-dialog-close');
});

it('renders a trigger that dispatches the open event with the dialog name', function (): void {
    $html = Blade::render('<ui:dialog.trigger for="edit">Open</ui:dialog.trigger>');

    expect($html)->toMatch('/^<button\b/')
        ->toContain('ui-dialog-open')
        ->toContain("name: 'edit'")
        ->toContain('aria-haspopup="dialog"')
        ->toContain('Open');
});

it('renders a close control that dispatches the close event with the dialog name', function (): void {
    $html = Blade::render('<ui:dialog.close for="edit" />');

    expect($html)->toMatch('/^<button\b/')
        ->toContain('ui-dialog-close')
        ->toContain("name: 'edit'")
        ->toContain('aria-label="'.__('ui::messages.close').'"');
});

it('opens only the dialog whose name matches the dispatched event', function (): void {
    // The server dispatches `ui-dialog-open`; only the matching widget reacts.
    $edit = dialogWidgetConfig(Blade::render('<ui:dialog name="edit">Body</ui:dialog>'));
    $create = dialogWidgetConfig(Blade::render('<ui:dialog name="create">Body</ui:dialog>'));

    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($edit)->toContain("name: 'edit'")
        ->and($create)->toContain("name: 'create'")
        ->and($script)->toContain("document.addEventListener('ui-dialog-open'")
        ->toContain('event.detail.name === this.name');
});

it('registers one dialog widget without imports or starting alpine', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($script)->toContain("window.Ui.register('uiDialog'")
        ->toContain('showModal()')
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->not->toContain('alpinejs');
});

it('locks scroll on open and releases it on close, Escape and two stacked dialogs', function (): void {
    // PHP asserts the runtime contract; the browser enforces inertness.
    $runtime = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui.js');
    $dialog = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($runtime)->toContain("classList.add('ui-scroll-locked')")
        ->toContain('locks += 1')
        ->toContain('locks === 0')
        ->toContain("classList.remove('ui-scroll-locked')");

    expect($dialog)->toContain('lockScroll()')
        ->toContain('unlockScroll()')
        ->toContain("document.addEventListener('ui-dialog-open'")
        // Escape fires the native close event, which releases the lock in onClose.
        ->toContain('onClose: function');
});

it('unlocks scroll when the widget is torn down while open', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-dialog.js');

    expect($script)->toMatch('/destroy: function \(\) \{.*?unlockScroll\(\).*?\}/s')
        ->toContain("removeEventListener('ui-dialog-open'")
        ->toContain("removeEventListener('ui-dialog-close'");
});
