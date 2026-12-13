<?php

declare(strict_types=1);

use EliCordero\Ui\Tests\Fixtures\Livewire\ButtonFixture;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

beforeEach(function (): void {
    $this->app->register(LivewireServiceProvider::class);
    $this->app['view']->addLocation(dirname(__DIR__).'/Fixtures/views');
});

function uiButtonTag(string $html): string
{
    preg_match('/<(?:button|a)\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function uiButtonClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', uiButtonTag($html), $matches);

    return $matches[1] ?? '';
}

it('renders distinct declared classes per variant', function (): void {
    $primary = uiButtonClasses(Blade::render('<ui:button variant="primary">Label</ui:button>'));
    $outline = uiButtonClasses(Blade::render('<ui:button variant="outline">Label</ui:button>'));

    expect($primary)->toContain('bg-ui-primary')
        ->and($outline)->toContain('border-ui-border')
        ->and($primary)->not->toBe($outline);
});

it('defaults to the outline variant', function (): void {
    $default = uiButtonClasses(Blade::render('<ui:button>Label</ui:button>'));

    expect($default)
        ->toBe(uiButtonClasses(Blade::render('<ui:button variant="outline">Label</ui:button>')))
        ->toContain('border-ui-border');
});

it('resolves phase 1 aliases to their canonical variant', function (): void {
    $aliases = [
        'default' => 'primary',
        'secondary' => 'subtle',
        'destructive' => 'danger',
    ];

    foreach ($aliases as $alias => $canonical) {
        expect(Blade::render('<ui:button variant="'.$alias.'">Label</ui:button>'))
            ->toBe(Blade::render('<ui:button variant="'.$canonical.'">Label</ui:button>'));
    }

    $link = Blade::render('<ui:button variant="link">Label</ui:button>');

    expect($link)
        ->not->toBe(Blade::render('<ui:button variant="primary">Label</ui:button>'))
        ->toContain('underline-offset-4');
});

it('rejects an undeclared variant naming the button and allowed values', function (): void {
    $message = '';

    try {
        Blade::render('<ui:button variant="ghosty">Label</ui:button>');
    } catch (Throwable $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('button')
        ->toContain('ghosty')
        ->toContain('outline');
});

it('rejects an undeclared size naming the button and allowed values', function (): void {
    $message = '';

    try {
        Blade::render('<ui:button size="huge">Label</ui:button>');
    } catch (Throwable $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('button')
        ->toContain('huge')
        ->toContain('lg');
});

it('applies the declared size classes', function (): void {
    $classes = [];

    foreach (['xs' => 'h-6', 'sm' => 'h-8', 'base' => 'h-9', 'lg' => 'h-10'] as $size => $token) {
        $classes[$size] = uiButtonClasses(Blade::render('<ui:button size="'.$size.'">Label</ui:button>'));

        expect($classes[$size])->toContain($token);
    }

    expect(array_unique(array_values($classes)))->toHaveCount(4);
});

it('defaults to the base size', function (): void {
    expect(uiButtonClasses(Blade::render('<ui:button>Label</ui:button>')))
        ->toBe(uiButtonClasses(Blade::render('<ui:button size="base">Label</ui:button>')))
        ->toContain('h-9');
});

it('renders a square box and keeps the icon slot', function (): void {
    $html = Blade::render('<ui:button square><x-slot:icon><svg data-icon="plus"></svg></x-slot:icon></ui:button>');

    expect(uiButtonClasses($html))->toContain('size-9')
        ->and($html)->toContain('data-icon="plus"');
});

it('brackets the label with leading and trailing icons', function (): void {
    $html = Blade::render('<ui:button><x-slot:icon>LEAD</x-slot:icon> LABEL <x-slot name="icon:trailing">TRAIL</x-slot></ui:button>');

    expect(strpos($html, 'LEAD'))->toBeLessThan(strpos($html, 'LABEL'))
        ->and(strpos($html, 'LABEL'))->toBeLessThan(strpos($html, 'TRAIL'));
});

it('marks the control busy and non-interactive while loading', function (): void {
    $html = Blade::render('<ui:button loading>Save</ui:button>');
    $tokens = preg_split('/\s+/', uiButtonClasses($html)) ?: [];

    expect(uiButtonTag($html))
        ->toContain('aria-busy="true"')
        ->toContain('disabled="disabled"')
        ->and($html)->toContain('Save')
        ->and($tokens)->toContain('pointer-events-none');
});

it('restores a normal interactive state when loading clears', function (): void {
    $html = Blade::render('<ui:button>Save</ui:button>');
    $tokens = preg_split('/\s+/', uiButtonClasses($html)) ?: [];

    expect(uiButtonTag($html))
        ->not->toContain('aria-busy')
        ->not->toContain('disabled=')
        ->and($tokens)->not->toContain('pointer-events-none');
});

it('renders an anchor when href is supplied', function (): void {
    $tag = uiButtonTag(Blade::render('<ui:button href="/dashboard" type="submit">Go</ui:button>'));

    expect($tag)->toStartWith('<a ')
        ->toContain('href="/dashboard"')
        ->not->toContain('type=');
});

it('makes a disabled anchor inert', function (): void {
    $tag = uiButtonTag(Blade::render('<ui:button href="/dashboard" disabled>Go</ui:button>'));

    expect($tag)->toStartWith('<a ')
        ->toContain('aria-disabled="true"')
        ->toContain('tabindex="-1"')
        ->not->toContain('href=');
});

it('forwards directives, id and a trailing caller class', function (): void {
    $html = Blade::render('<ui:button wire:click="save" wire:loading.attr="disabled" id="submit" class="caller-class">Save</ui:button>');
    $classes = uiButtonClasses($html);

    expect(uiButtonTag($html))
        ->toContain('wire:click="save"')
        ->toContain('wire:loading.attr="disabled"')
        ->toContain('id="submit"')
        ->and($classes)->toEndWith('caller-class')
        ->and(strpos($classes, 'border-ui-border'))->toBeLessThan(strpos($classes, 'caller-class'));
});

it('uses the requested type inside a form', function (): void {
    $submit = uiButtonTag(Blade::render('<form><ui:button type="submit">Send</ui:button></form>'));
    $default = uiButtonTag(Blade::render('<form><ui:button>Send</ui:button></form>'));

    expect($submit)->toContain('type="submit"')
        ->and($default)->toContain('type="button"')
        ->not->toContain('type="submit"');
});

it('runs wire:click and scopes loading state to the button', function (): void {
    $component = Livewire::test(ButtonFixture::class);
    $html = (string) $component->html(true);
    $tag = uiButtonTag($html);

    expect($tag)
        ->toContain('wire:click="increment"')
        ->toContain('wire:loading.attr="disabled"')
        ->toContain('wire:target="increment"');

    $outside = str_replace($tag, '', $html);

    expect($outside)
        ->not->toContain('wire:click')
        ->not->toContain('wire:loading.attr');

    $component->call('increment')->assertSet('count', 1);

    expect((string) $component->html(true))->toContain('Count: 1');
});
