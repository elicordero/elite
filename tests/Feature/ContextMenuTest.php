<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function contextMenuSource(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-context-menu.js');
}

function contextMenuView(string $path): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/'.$path);
}

function contextMenuPanelTag(string $html): string
{
    preg_match('/<div\b[^>]*role="menu"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function contextMenuPanelClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', contextMenuPanelTag($html), $matches);

    return $matches[1] ?? '';
}

function contextMenuSample(): string
{
    return Blade::render(<<<'BLADE'
        <ui:context-menu>
            <div>Right-click me</div>
            <x-slot:menu>
                <ui:context-menu.item href="/open">Open</ui:context-menu.item>
                <ui:context-menu.separator />
                <ui:context-menu.item>Archive</ui:context-menu.item>
            </x-slot:menu>
        </ui:context-menu>
        BLADE);
}

it('opens at pointer coordinates inside a top-layer menu panel', function (): void {
    $html = contextMenuSample();
    $panel = contextMenuPanelTag($html);

    expect($html)
        ->toContain('x-data="uiContextMenu()"')
        ->toContain('@contextmenu.prevent="openAt($event.clientX, $event.clientY)"')
        ->and($panel)
        ->toContain('popover="manual"')
        ->toContain('role="menu"')
        ->toContain('style="left: 0; top: 0;"')
        ->and(contextMenuPanelClasses($html))
        ->toContain((string) config('ui.variants.context-menu.panel'))
        ->toContain('hidden');
});

it('clamps the panel to the viewport in the widget', function (): void {
    $source = contextMenuSource();

    expect($source)
        ->toContain('showPopover')
        ->toContain("classList.remove('hidden')")
        ->toContain('Math.min')
        ->toContain('Math.max')
        ->toContain('window.innerWidth')
        ->toContain('window.innerHeight')
        ->toContain('offsetWidth')
        ->toContain('offsetHeight')
        ->toContain('panel.style.left =')
        ->toContain('panel.style.top =');
});

it('opens from the keyboard anchored to the trigger area', function (): void {
    $html = contextMenuSample();

    expect($html)
        ->toContain('@keydown="openFromKeyboard($event)"')
        ->and(contextMenuSource())
        ->toContain("event.key !== 'ContextMenu'")
        ->toContain("event.key === 'F10'")
        ->toContain('event.shiftKey')
        ->toContain('getBoundingClientRect')
        ->toContain('openAt(rect.left');
});

it('focuses the first item when it opens', function (): void {
    expect(contextMenuSource())
        ->toContain("querySelectorAll('[role=\"menuitem\"]')")
        ->toContain('this.items()[0]')
        ->toContain('.focus()');
});

it('closes on escape, outside click and scroll through removable listeners', function (): void {
    $source = contextMenuSource();

    expect($source)
        ->toContain("case 'Escape':")
        ->toContain('close(true)')
        ->toContain('closeOnOutside')
        ->toContain('closeOnScroll')
        ->toContain("document.addEventListener('click'")
        ->toContain("document.removeEventListener('click'")
        ->toContain("document.addEventListener('scroll'")
        ->toContain("document.removeEventListener('scroll'")
        ->toContain('destroy:')
        ->toContain('$refs.area.focus()');
});

it('renders link and action items with the menu contract', function (): void {
    $link = Blade::render('<ui:context-menu.item href="/reports">Reports</ui:context-menu.item>');
    $action = Blade::render('<ui:context-menu.item>Export</ui:context-menu.item>');

    expect($link)
        ->toMatch('/<a\b[^>]*href="\/reports"[^>]*>/')
        ->toContain('role="menuitem"')
        ->toContain('tabindex="-1"')
        ->and($action)
        ->toMatch('/<button\b[^>]*type="button"[^>]*>/')
        ->not->toContain('href=')
        ->toContain('role="menuitem"')
        ->toContain('tabindex="-1"');
});

it('renders item icons as decorative and separators as non-focusable dividers', function (): void {
    $html = contextMenuSample();

    preg_match('/<div\b[^>]*role="separator"[^>]*>/', $html, $matches);
    $separator = $matches[0] ?? '';

    expect($separator)
        ->toContain('role="separator"')
        ->not->toContain('tabindex')
        ->not->toContain('aria-disabled')
        ->and(Blade::render('<ui:context-menu.item icon="check">Done</ui:context-menu.item>'))
        ->toContain('aria-hidden="true"')
        ->toContain('<svg');
});

it('excludes the open panel from server re-renders', function (): void {
    expect(contextMenuView('context-menu.blade.php'))
        ->toContain('wire:ignore')
        ->and(contextMenuSample())->toContain('wire:ignore');
});

it('registers one uiContextMenu widget without starting alpine', function (): void {
    $source = contextMenuSource();

    expect(substr_count($source, "window.Ui.register('uiContextMenu'"))->toBe(1)
        ->and($source)
        ->toContain('if (!window.Ui)')
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->not->toContain('alpinejs');
});
