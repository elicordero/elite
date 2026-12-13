<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function commandPalette(): string
{
    return Blade::render(<<<'BLADE'
        <ui:command>
            <ui:command.item href="/settings">Settings</ui:command.item>
            <ui:command.item value="logout">Log out</ui:command.item>
        </ui:command>
        BLADE);
}

function commandInputTag(string $html): string
{
    preg_match('/<input\b[^>]*role="combobox"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function commandListTag(string $html): string
{
    preg_match('/<div\b[^>]*role="listbox"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function commandItemTags(string $html): array
{
    preg_match_all('/<(?:a|button)\b[^>]*role="option"[^>]*>/', $html, $matches);

    return $matches[0];
}

function commandSource(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-combobox.js');
}

it('renders a combobox input inside the command panel that filters the list', function (): void {
    $html = commandPalette();
    $list = commandListTag($html);
    $input = commandInputTag($html);

    preg_match('/id="(ui-listbox-[^"]+)"/', $list, $matches);
    $listboxId = $matches[1] ?? '';

    expect($html)
        ->toContain(config('ui.variants.command.panel'))
        ->toContain(config('ui.variants.command.input'))
        ->toContain(config('ui.variants.command.list'))
        ->and($list)->toContain('role="listbox"')
        ->and($input)
        ->toContain('role="combobox"')
        ->toContain('aria-controls="'.$listboxId.'"')
        ->toContain('aria-autocomplete="list"')
        ->toContain('@input="query = $event.target.value; filter()"');
});

it('renders a destination item as a link and a plain item as an action button', function (): void {
    $html = commandPalette();
    $items = commandItemTags($html);

    expect($items)->toHaveCount(2)
        ->and($items[0])->toMatch('/^<a\b/')
        ->toContain('href="/settings"')
        ->toContain('role="option"')
        ->and($items[1])->toMatch('/^<button\b/')
        ->toContain('type="button"')
        ->toContain('role="option"')
        ->not->toContain('href=');
});

it('activates the active item on Enter through the shared widget', function (): void {
    $html = commandPalette();
    $source = commandSource();

    expect(commandInputTag($html))->toContain('@keydown="onKeydown($event)"')
        ->and($html)->toContain('x-data="uiCombobox(')
        ->toContain('\u0022activate\u0022:true')
        ->and($source)
        ->toContain('selectActive: function ()')
        ->toContain('this.selectActive()')
        ->toContain('option.click()')
        ->toContain('this.activate');
});

it('runs the action and closes the palette when an item is activated', function (): void {
    $html = commandPalette();
    $source = commandSource();

    $choose = substr($source, (int) strpos($source, 'choose: function'));
    $choose = substr($choose, 0, (int) strpos($choose, 'close: function'));

    expect(commandListTag($html))->toContain('@click="select($event)"')
        ->and($source)->toContain("\$dispatch('ui-combobox-select'")
        ->and($choose)
        ->toContain('this.close()')
        ->toContain('option.click()')
        ->and(strpos($choose, 'this.close()'))->toBeLessThan(strpos($choose, 'option.click()'));
});

it('composes inside a dialog palette', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:dialog name="palette">
            <ui:command>
                <ui:command.item value="settings">Settings</ui:command.item>
            </ui:command>
        </ui:dialog>
        BLADE);

    expect($html)
        ->toContain('<dialog')
        ->toContain('role="combobox"')
        ->toContain('role="listbox"')
        ->toContain('Settings');
});

it('shares the single combobox registration instead of adding a second widget', function (): void {
    $source = commandSource();
    $commandView = (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/command.blade.php');

    expect(substr_count($source, "window.Ui.register('uiCombobox'"))->toBe(1)
        ->and(strpos($commandView, 'uiCombobox('))->not->toBeFalse()
        ->and($commandView)->not->toContain('Ui.register')
        ->and($source)
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->not->toContain('fetch(')
        ->not->toContain('axios');
});
