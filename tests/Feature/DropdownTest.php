<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function dropdownTriggerTag(string $html): string
{
    preg_match('/<button\b[^>]*aria-haspopup="menu"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function dropdownPanelTag(string $html): string
{
    preg_match('/<div\b[^>]*role="menu"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function dropdownPanelClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', dropdownPanelTag($html), $matches);

    return $matches[1] ?? '';
}

function dropdownSource(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-menu.js');
}

function dropdownView(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/dropdown.blade.php');
}

it('renders the trigger slot as-is without wrapping it in a button', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:button>Open</ui:button></x-slot:trigger>
            <ui:dropdown.item href="/edit">Edit</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    expect(substr_count($html, '<button'))->toBe(1)
        ->and($html)->not->toContain('aria-haspopup')
        ->and(dropdownView())->not->toContain('<button');
});

it('renders the trigger component as one menu button carrying the popup contract', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:dropdown.trigger>Actions</ui:dropdown.trigger></x-slot:trigger>
            <ui:dropdown.item href="/edit">Edit</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    $trigger = dropdownTriggerTag($html);

    expect(substr_count($html, '<button'))->toBe(1)
        ->and($trigger)
        ->toContain('type="button"')
        ->toContain('aria-haspopup="menu"')
        ->toContain('aria-expanded="false"')
        ->toContain('x-bind:aria-expanded="open ? \'true\' : \'false\'"')
        ->toContain('x-bind:aria-controls="panelId"')
        ->toContain('@click="toggle()"')
        ->and($html)->toContain('Actions');

    preg_match('/id="(ui-menu-[^"]+)"/', $html, $panelId);

    expect($panelId[1] ?? null)->not->toBeNull()
        ->and(substr_count($html, $panelId[1]))->toBe(2);
});

it('styles the trigger button through the button variant set', function (): void {
    $default = Blade::render('<ui:dropdown.trigger>Actions</ui:dropdown.trigger>');
    $primary = Blade::render('<ui:dropdown.trigger variant="primary" size="sm">Save</ui:dropdown.trigger>');

    expect($default)
        ->toContain('bg-ui-background')
        ->toContain('h-9')
        ->and($primary)
        ->toContain('bg-ui-primary')
        ->toContain('h-8')
        ->not->toContain('h-9');
});

it('renders the panel as a menu inside the relative trigger container', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:dropdown.trigger>Actions</ui:dropdown.trigger></x-slot:trigger>
            <ui:dropdown.item>Edit</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    $panel = dropdownPanelTag($html);

    expect($panel)
        ->toContain('role="menu"')
        ->toContain('absolute')
        ->and(dropdownPanelClasses($html))->toContain('absolute')
        ->and(strpos($html, 'x-data='))->toBeLessThan(strpos($html, 'role="menu"'))
        ->and(strpos($html, 'role="menu"'))->toBeLessThan(strrpos($html, '</div>'))
        ->and(substr_count($html, 'relative'))->toBe(1);
});

it('renders every entry as a menuitem with roving tabindex', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:dropdown.trigger>Actions</ui:dropdown.trigger></x-slot:trigger>
            <ui:dropdown.item>Edit</ui:dropdown.item>
            <ui:dropdown.item>Delete</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    preg_match_all('/<(?:button|a)\b[^>]*role="menuitem"[^>]*>/', $html, $items);

    expect($items[0])->toHaveCount(2);

    foreach ($items[0] as $item) {
        expect($item)->toContain('tabindex="-1"');
    }
});

it('keeps the first and last item as the focus targets while the browser moves focus', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:dropdown.trigger>Actions</ui:dropdown.trigger></x-slot:trigger>
            <ui:dropdown.item>One</ui:dropdown.item>
            <ui:dropdown.item>Two</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    $source = dropdownSource();

    expect(substr_count($html, 'tabindex="-1"'))->toBe(2)
        ->and($source)
        ->toContain("position === 'top'")
        ->toContain('items[items.length - 1]')
        ->toContain('.focus()')
        ->toContain("case 'ArrowDown':")
        ->toContain("case 'ArrowUp':")
        ->toContain("case 'Home':")
        ->toContain("case 'End':")
        ->toContain('close(true)');
});

it('closes on selection and on an outside click through the widget', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:dropdown.trigger>Actions</ui:dropdown.trigger></x-slot:trigger>
            <ui:dropdown.item>Edit</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    $source = dropdownSource();

    expect(dropdownPanelTag($html))->toContain('@click="select($event)"')
        ->and($source)
        ->toContain('select: function')
        ->toContain('closeOnOutside')
        ->toContain("case 'Escape':")
        ->toContain("case 'Tab':")
        ->toContain('close(false)');
});

it('marks disabled items inert and skips them in navigation', function (): void {
    $action = Blade::render('<ui:dropdown.item disabled>Archive</ui:dropdown.item>');
    $link = Blade::render('<ui:dropdown.item href="/archive" disabled>Archive</ui:dropdown.item>');

    expect($action)
        ->toContain('aria-disabled="true"')
        ->and($link)->toContain('aria-disabled="true"')
        ->not->toContain('href=')
        ->and(dropdownSource())->toContain('aria-disabled');
});

it('renders separators as non-focusable dividers', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dropdown>
            <x-slot:trigger><ui:dropdown.trigger>Actions</ui:dropdown.trigger></x-slot:trigger>
            <ui:dropdown.item>Edit</ui:dropdown.item>
            <ui:dropdown.separator />
            <ui:dropdown.item>Delete</ui:dropdown.item>
        </ui:dropdown>
        BLADE);

    preg_match('/<div\b[^>]*role="separator"[^>]*>/', $html, $matches);
    $separator = $matches[0] ?? '';

    expect($separator)
        ->toContain('role="separator"')
        ->not->toContain('tabindex')
        ->not->toContain('aria-disabled');
});

it('renders an item with href as a link and a plain item as an action button', function (): void {
    $link = Blade::render('<ui:dropdown.item href="/reports">Reports</ui:dropdown.item>');
    $action = Blade::render('<ui:dropdown.item>Export</ui:dropdown.item>');

    expect($link)
        ->toMatch('/<a\b[^>]*href="\/reports"[^>]*>/')
        ->toContain('role="menuitem"')
        ->and($action)
        ->toMatch('/<button\b[^>]*type="button"[^>]*>/')
        ->not->toContain('href=')
        ->toContain('role="menuitem"');
});

it('renders an item icon before the label and hides it from assistive tech', function (): void {
    $html = Blade::render('<ui:dropdown.item icon="check">Done</ui:dropdown.item>');

    expect($html)
        ->toContain('<svg')
        ->toContain('aria-hidden="true"')
        ->and(strpos($html, '<svg'))->toBeLessThan(strpos($html, 'Done'));
});

it('maps each position and align to a distinct placement class list', function (): void {
    $positions = (array) config('ui.variants.dropdown.positions');
    $aligns = (array) config('ui.variants.dropdown.aligns');

    $rendered = [];

    foreach (array_keys($positions) as $position) {
        $html = Blade::render('<ui:dropdown position="'.$position.'">Menu</ui:dropdown>');
        $rendered[$position] = dropdownPanelClasses($html);

        expect($rendered[$position])->toContain($positions[$position]);
    }

    expect(array_unique($rendered))->toHaveCount(count($positions));

    $aligned = [];

    foreach (array_keys($aligns) as $align) {
        $html = Blade::render('<ui:dropdown align="'.$align.'">Menu</ui:dropdown>');
        $aligned[$align] = dropdownPanelClasses($html);

        expect($aligned[$align])->toContain($aligns[$align]);
    }

    expect(array_unique($aligned))->toHaveCount(count($aligns));
});

it('defaults to bottom with start alignment and no spacing props', function (): void {
    $default = Blade::render('<ui:dropdown>Menu</ui:dropdown>');
    $explicit = Blade::render('<ui:dropdown position="bottom" align="start">Menu</ui:dropdown>');

    expect(dropdownPanelClasses($default))->toBe(dropdownPanelClasses($explicit))
        ->toContain(config('ui.variants.dropdown.positions.bottom'))
        ->toContain(config('ui.variants.dropdown.aligns.start'))
        ->and($default)->not->toContain('--ui-menu-');
});

it('registers one uiMenu widget that owns dismissal listeners without starting alpine', function (): void {
    $source = dropdownSource();

    expect($source)
        ->toContain("window.Ui.register('uiMenu'")
        ->toContain('if (!window.Ui)')
        ->toContain("document.addEventListener('click'")
        ->toContain("document.removeEventListener('click'")
        ->toContain("document.addEventListener('keydown'")
        ->toContain("document.removeEventListener('keydown'")
        ->toContain('destroy:')
        ->toContain('panelId:')
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->not->toContain('alpinejs')
        ->not->toContain('gap')
        ->not->toContain('offset');
});
