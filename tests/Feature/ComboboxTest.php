<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function comboboxInputTag(string $html): string
{
    preg_match('/<input\b[^>]*role="combobox"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function comboboxListboxTag(string $html): string
{
    preg_match('/<div\b[^>]*role="listbox"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function comboboxOptionTags(string $html): array
{
    preg_match_all('/<div\b[^>]*role="option"[^>]*>/', $html, $matches);

    return $matches[0];
}

function comboboxHiddenTag(string $html): string
{
    preg_match('/<input\b[^>]*type="hidden"[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function comboboxSource(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-combobox.js');
}

function comboboxBasic(): string
{
    return Blade::render(<<<'BLADE'
        <ui:combobox>
            <ui:combobox.option value="us" label="United States" />
            <ui:combobox.option value="ca" label="Canada" />
        </ui:combobox>
        BLADE);
}

it('renders the input with the combobox role, expansion, controls and autocomplete', function (): void {
    $html = comboboxBasic();
    $input = comboboxInputTag($html);
    $listbox = comboboxListboxTag($html);

    preg_match('/id="(ui-listbox-[^"]+)"/', $listbox, $matches);
    $listboxId = $matches[1] ?? '';

    expect($input)
        ->toContain('role="combobox"')
        ->toContain('aria-expanded="false"')
        ->toContain("x-bind:aria-expanded=\"open ? 'true' : 'false'\"")
        ->toContain('aria-autocomplete="list"')
        ->toContain('aria-controls="'.$listboxId.'"')
        ->and($listbox)->toContain('role="listbox"')
        ->and($listboxId)->toStartWith('ui-listbox-');
});

it('reports autocomplete none when filtering is disabled', function (): void {
    $html = Blade::render('<ui:combobox :searchable="false"><ui:combobox.option value="us" label="United States" /></ui:combobox>');

    expect(comboboxInputTag($html))
        ->toContain('aria-autocomplete="none"')
        ->not->toContain('@input=');
});

it('points aria-activedescendant at the active option and clears it when none is active', function (): void {
    $html = comboboxBasic();
    $input = comboboxInputTag($html);

    expect($input)
        ->toContain('x-bind:aria-activedescendant="active"')
        ->not->toMatch('/aria-activedescendant="ui-option-/')
        ->and(comboboxSource())
        ->toContain('this.active = enabled.length ? enabled[0].id : null')
        ->toContain('this.active = null')
        // Focus never leaves the input: the widget moves the active id, not focus.
        ->not->toContain('.focus()');
});

it('renders the popup and its options with stable ids and a single selected state', function (): void {
    $html = comboboxBasic();
    $options = comboboxOptionTags($html);

    expect($options)->toHaveCount(2);

    $ids = [];

    foreach ($options as $option) {
        preg_match('/id="(ui-option-[^"]+)"/', $option, $matches);

        expect($option)
            ->toContain('role="option"')
            ->toContain('aria-selected="false"')
            ->toContain("x-bind:aria-selected=\"active === '".($matches[1] ?? '')."' ? 'true' : 'false'\"");

        $ids[] = $matches[1] ?? '';
    }

    expect(array_unique($ids))->toHaveCount(2)
        ->and($ids[0])->not->toBe('');
});

it('narrows options by label or keywords and resets the active option to the first match', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:combobox>
            <ui:combobox.option value="us" label="United States" keywords="usa america" />
            <ui:combobox.option value="ca" label="Canada" keywords="canuck" />
        </ui:combobox>
        BLADE);

    expect(comboboxOptionTags($html)[0])->toContain('data-keywords="usa america"')
        ->and(comboboxInputTag($html))->toContain('@input="query = $event.target.value; filter()"')
        ->and(comboboxSource())
        ->toContain('data-keywords')
        ->toContain('option.hidden = !self.matches(option)')
        ->toContain('this.active = enabled.length ? enabled[0].id : null')
        ->toContain('this.activeIndex = enabled.length ? 0 : -1');
});

it('renders the empty text and the configured empty class when nothing matches', function (): void {
    $html = Blade::render('<ui:combobox><ui:combobox.option value="us" label="United States" /></ui:combobox>');
    $custom = Blade::render('<ui:combobox empty="Nothing here"><ui:combobox.option value="us" label="United States" /></ui:combobox>');

    expect($html)
        ->toContain('No results found')
        ->toContain('x-show="!selectable().length"')
        ->toContain(config('ui.variants.combobox.empty'))
        ->and($custom)->toContain('Nothing here')
        ->not->toContain('No results found');
});

it('implements the keyboard contract: arrows with wrap, Enter, Escape and Tab', function (): void {
    $source = comboboxSource();

    $tabCase = substr($source, (int) strpos($source, "case 'Tab':"));
    $tabCase = substr($tabCase, 0, (int) strpos($tabCase, 'break'));

    expect($source)
        ->toContain("case 'ArrowDown':")
        ->toContain("case 'ArrowUp':")
        ->toContain("case 'Enter':")
        ->toContain("case 'Escape':")
        ->toContain("case 'Tab':")
        ->toContain('(index + 1) % options.length')
        ->toContain('options.length - 1')
        // Tab closes without trapping focus; only the browser moves focus.
        ->and($tabCase)
        ->toContain('this.close()')
        ->not->toContain('preventDefault');
});

it('routes wire bindings to the hidden value input and writes value plus label', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:combobox name="country" wire:model.live="country" wire:change="sync" id="country-search">
            <ui:combobox.option value="us" label="United States" />
        </ui:combobox>
        BLADE);

    $hidden = comboboxHiddenTag($html);
    $visible = comboboxInputTag($html);

    expect($hidden)
        ->toContain('type="hidden"')
        ->toContain('name="country"')
        ->toContain('wire:model.live="country"')
        ->toContain('wire:change="sync"')
        ->toContain('x-ref="value"')
        ->toContain('x-bind:value="value"')
        // The visible input holds the query, never the bound value.
        ->and($visible)
        ->not->toContain('wire:model')
        ->not->toContain('wire:change')
        ->toContain('id="country-search"')
        ->and(comboboxSource())
        ->toContain("option.getAttribute('data-value')")
        ->toContain("option.getAttribute('data-label')")
        ->toContain('this.$refs.value.value = this.value')
        ->toContain("new Event('input', { bubbles: true })")
        ->toContain("new Event('change', { bubbles: true })")
        ->toContain('this.$refs.input.value = this.label')
        ->toContain("\$dispatch('ui-combobox-select'");
});

it('announces disabled options and never lets them become active', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:combobox>
            <ui:combobox.option value="us" label="United States" disabled />
        </ui:combobox>
        BLADE);

    expect(comboboxOptionTags($html)[0])
        ->toContain('aria-disabled="true"')
        ->toContain('role="option"')
        ->and(comboboxSource())
        ->toContain("getAttribute('aria-disabled') !== 'true'")
        ->toContain("option.getAttribute('aria-disabled') === 'true'");
});

it('filters locally and ships no request code', function (): void {
    $source = comboboxSource();

    expect($source)
        ->not->toContain('fetch(')
        ->not->toContain('axios')
        ->not->toContain('XMLHttpRequest')
        ->and(comboboxInputTag(comboboxBasic()))
        ->toContain('@input="query = $event.target.value; filter()"');
});

it('registers one uiCombobox widget and tears down its document listener', function (): void {
    $source = comboboxSource();

    expect(substr_count($source, "window.Ui.register('uiCombobox'"))->toBe(1)
        ->and($source)
        ->toContain('if (!window.Ui)')
        ->toContain("document.addEventListener('click'")
        ->toContain("document.removeEventListener('click'")
        ->toContain('destroy:')
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->not->toContain('alpinejs');
});
