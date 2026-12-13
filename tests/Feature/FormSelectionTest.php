<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Livewire\Component;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

beforeEach(function (): void {
    $this->app->register(LivewireServiceProvider::class);
});

function uiSelectionTag(string $html, string $tag): string
{
    preg_match('/<'.$tag.'\b[^>]*>/i', $html, $matches);

    return $matches[0] ?? '';
}

/**
 * @return array<int, string>
 */
function uiSelectionTags(string $html, string $tag): array
{
    preg_match_all('/<'.$tag.'\b[^>]*>/i', $html, $matches);

    return $matches[0];
}

function uiSelectionShareErrors(array $messages): void
{
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag($messages));

    view()->share('errors', $errors);
}

final class FormSelectionMultiSelect extends Component
{
    /**
     * @var array<int, string>
     */
    public array $selected = [];

    public function render(): string
    {
        return <<<'BLADE'
        <div>
            <ui:select name="tags" multiple wire:model="selected">
                <option value="a" @selected(in_array('a', $selected, true))>A</option>
                <option value="b" @selected(in_array('b', $selected, true))>B</option>
                <option value="c" @selected(in_array('c', $selected, true))>C</option>
            </ui:select>
        </div>
        BLADE;
    }
}

final class FormSelectionSwitch extends Component
{
    public bool $enabled = false;

    public function render(): string
    {
        return <<<'BLADE'
        <div>
            <ui:switch name="notifications" label="Notifications" description="Send me email" :checked="$enabled" wire:model="enabled" />
        </div>
        BLADE;
    }
}

final class FormSelectionRadioGroup extends Component
{
    public string $role = 'admin';

    public function render(): string
    {
        return <<<'BLADE'
        <div>
            <ui:radio.group name="role" label="Role">
                <ui:radio.item value="admin" label="Admin" wire:model="role" :checked="$role === 'admin'" />
                <ui:radio.item value="editor" label="Editor" wire:model="role" :checked="$role === 'editor'" />
                <ui:radio.item value="viewer" label="Viewer" wire:model="role" :checked="$role === 'viewer'" />
            </ui:radio.group>
        </div>
        BLADE;
    }
}

it('renders a native select whose options come from the slot', function (): void {
    $html = (string) Blade::render(
        '<ui:select name="country"><option value="us">United States</option><option value="ca">Canada</option></ui:select>',
    );

    expect($html)
        ->toContain('<select')
        ->toContain('<option value="us">United States</option>')
        ->toContain('<option value="ca">Canada</option>');
});

it('places wire:model on the rendered element and never on a wrapper', function (): void {
    $select = (string) Blade::render('<ui:select name="country" label="Country" wire:model="country"><option value="us">US</option></ui:select>');
    $checkbox = (string) Blade::render('<ui:checkbox name="terms" label="Terms" wire:model="terms" />');
    $switch = (string) Blade::render('<ui:switch name="notify" label="Notify" wire:model="notify" />');
    $radio = (string) Blade::render('<ui:radio.group name="role" label="Role"><ui:radio.item value="admin" label="Admin" wire:model="role" /></ui:radio.group>');

    $tags = [
        uiSelectionTag($select, 'select'),
        uiSelectionTag($checkbox, 'input'),
        uiSelectionTag($switch, 'input'),
        uiSelectionTag($radio, 'input'),
    ];

    foreach ($tags as $tag) {
        expect($tag)->toContain('wire:model');
    }

    expect(str_replace($tags[0], '', $select))->not->toContain('wire:model')
        ->and(str_replace($tags[1], '', $checkbox))->not->toContain('wire:model')
        ->and(str_replace($tags[2], '', $switch))->not->toContain('wire:model')
        ->and(str_replace($tags[3], '', $radio))->not->toContain('wire:model');
});

it('rejects the listbox and combobox select variants naming the allowed values', function (string $variant): void {
    $message = '';

    try {
        Blade::render('<ui:select variant="'.$variant.'" name="country"><option value="us">US</option></ui:select>');
    } catch (Throwable $exception) {
        $message = $exception->getMessage();
    }

    expect($message)
        ->toContain('select')
        ->toContain($variant)
        ->toContain('native');
})->with(['listbox', 'combobox']);

it('renders a multiple select whose bound value is an array of selected options', function (): void {
    $component = Livewire::test(FormSelectionMultiSelect::class);

    expect(uiSelectionTag((string) $component->html(true), 'select'))->toContain('multiple="multiple"');

    $component->set('selected', ['a', 'b']);

    $html = (string) $component->html(true);
    $options = implode(' ', uiSelectionTags($html, 'option'));

    expect($component->get('selected'))->toBe(['a', 'b'])
        ->and($options)->toContain('selected');

    $selectedOptions = array_values(array_filter(
        uiSelectionTags($html, 'option'),
        fn (string $option): bool => str_contains($option, ' selected'),
    ));

    expect($selectedOptions)->toHaveCount(2)
        ->and(implode(' ', $selectedOptions))->toContain('value="a"')
        ->and(implode(' ', $selectedOptions))->toContain('value="b"');
});

it('renders the placeholder as a disabled option that is not selected once a value exists', function (): void {
    $empty = (string) Blade::render(
        '<ui:select name="country" placeholder="Pick a country"><option value="us">US</option></ui:select>',
    );

    $placeholder = uiSelectionTag($empty, 'option');

    expect($placeholder)
        ->toContain('value=""')
        ->toContain('disabled')
        ->not->toContain('selected');

    $filled = (string) Blade::render(
        '<ui:select name="country" placeholder="Pick a country"><option value="us" selected>US</option></ui:select>',
    );

    $placeholder = uiSelectionTag($filled, 'option');

    expect($placeholder)
        ->toContain('disabled')
        ->not->toContain('selected')
        ->and($filled)->toContain('<option value="us" selected>US</option>');
});

it('renders the checkbox tri-state with a mixed state exposed to assistive tech', function (): void {
    $unchecked = uiSelectionTag((string) Blade::render('<ui:checkbox name="terms" label="Terms" />'), 'input');
    $checked = uiSelectionTag((string) Blade::render('<ui:checkbox name="terms" label="Terms" checked />'), 'input');
    $mixed = uiSelectionTag((string) Blade::render('<ui:checkbox name="terms" label="Terms" indeterminate />'), 'input');

    expect($unchecked)
        ->toContain('type="checkbox"')
        ->not->toContain('checked')
        ->not->toContain('indeterminate')
        ->not->toContain('aria-checked');

    expect($checked)
        ->toContain('checked="checked"')
        ->not->toContain('indeterminate');

    expect($mixed)
        ->toContain('aria-checked="mixed"')
        ->toContain('$el.indeterminate = true')
        ->not->toContain('checked="checked"');
});

it('renders a switch with role and native checked state', function (): void {
    $off = uiSelectionTag((string) Blade::render('<ui:switch name="notify" label="Notify" />'), 'input');
    $on = uiSelectionTag((string) Blade::render('<ui:switch name="notify" label="Notify" checked />'), 'input');

    expect($off)
        ->toContain('type="checkbox"')
        ->toContain('role="switch"')
        ->not->toContain('aria-checked')
        ->not->toContain('checked="checked"');

    expect($on)
        ->toContain('role="switch"')
        ->toContain('checked="checked"');
});

it('toggles the switch through its wire:model binding', function (): void {
    $component = Livewire::test(FormSelectionSwitch::class);

    expect(uiSelectionTag((string) $component->html(true), 'input'))->not->toContain('checked="checked"');

    $component->set('enabled', true);

    $html = (string) $component->html(true);

    expect($component->get('enabled'))->toBeTrue()
        ->and(uiSelectionTag($html, 'input'))
        ->toContain('role="switch"')
        ->toContain('checked="checked"');

    $component->set('enabled', false);

    expect($component->get('enabled'))->toBeFalse()
        ->and(uiSelectionTag((string) $component->html(true), 'input'))->not->toContain('checked="checked"');
});

it('renders a radio group with one shared name and binds the selected value', function (): void {
    $component = Livewire::test(FormSelectionRadioGroup::class);

    $radios = uiSelectionTags((string) $component->html(true), 'input');

    expect($radios)->toHaveCount(3);

    foreach ($radios as $radio) {
        expect($radio)
            ->toContain('type="radio"')
            ->toContain('name="role"')
            ->toContain('wire:model="role"');
    }

    $component->set('role', 'editor');

    $html = (string) $component->html(true);
    $radios = uiSelectionTags($html, 'input');

    $checked = array_values(array_filter(
        $radios,
        fn (string $radio): bool => str_contains($radio, 'checked="checked"'),
    ));

    expect($component->get('role'))->toBe('editor')
        ->and($checked)->toHaveCount(1)
        ->and($checked[0])->toContain('value="editor"');
});

it('associates every label with the control id', function (): void {
    $controls = [
        'select' => (string) Blade::render('<ui:select name="country" label="Country"><option value="us">US</option></ui:select>'),
        'checkbox' => (string) Blade::render('<ui:checkbox name="terms" label="Terms" />'),
        'switch' => (string) Blade::render('<ui:switch name="notify" label="Notify" />'),
        'radio' => (string) Blade::render('<ui:radio.group name="role" label="Role"><ui:radio.item value="admin" label="Admin" /><ui:radio.item value="editor" label="Editor" /></ui:radio.group>'),
    ];

    foreach ($controls as $name => $html) {
        preg_match('/<label[^>]*\bfor="([^"]*)"/', $html, $label);
        preg_match('/<(?:select|input)\b[^>]*\bid="([^"]*)"/', $html, $control);

        expect($label[1] ?? null)->toBe($control[1] ?? null, $name);
    }
});

it('wires the description and error ids into aria-describedby', function (): void {
    uiSelectionShareErrors(['terms' => ['You must accept the terms.']]);

    $checkbox = uiSelectionTag(
        (string) Blade::render('<ui:checkbox name="terms" label="Terms" description="Please accept" />'),
        'input',
    );
    $switch = uiSelectionTag(
        (string) Blade::render('<ui:switch name="notify" label="Notify" description="Send me email" />'),
        'input',
    );

    expect($checkbox)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="terms-description terms-error"');

    expect($switch)
        ->toContain('aria-describedby="notify-description"');
});

it('derives invalid from the error bag and lets an explicit invalid override it', function (): void {
    uiSelectionShareErrors(['country' => ['Pick a valid country.']]);

    $derived = uiSelectionTag((string) Blade::render('<ui:select name="country"><option value="us">US</option></ui:select>'), 'select');
    $overridden = uiSelectionTag((string) Blade::render('<ui:select name="city" :invalid="false"><option value="us">US</option></ui:select>'), 'select');

    expect($derived)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="country-error"');

    expect($overridden)->not->toContain('aria-invalid="true"');
});

it('announces required on every selection control', function (): void {
    $controls = [
        'select' => (string) Blade::render('<ui:select name="country" label="Country" required><option value="us">US</option></ui:select>'),
        'checkbox' => (string) Blade::render('<ui:checkbox name="terms" label="Terms" required />'),
        'switch' => (string) Blade::render('<ui:switch name="notify" label="Notify" required />'),
        'radio' => (string) Blade::render('<ui:radio.group name="role" label="Role" required><ui:radio.item value="admin" label="Admin" /></ui:radio.group>'),
    ];

    foreach ($controls as $name => $html) {
        $control = uiSelectionTag($html, in_array($name, ['select'], true) ? 'select' : 'input');

        expect($control)->toContain('aria-required="true"', $name)
            ->and($html)->toContain(__('ui::messages.required'), $name);
    }
});
