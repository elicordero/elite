<?php

declare(strict_types=1);

use EliCordero\Ui\UiServiceProvider;
use Illuminate\Support\Facades\Blade;

// The syntax tests use a `probe` fixture so they never depend on which
// components the package ships.
beforeEach(function (): void {
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');
});

it('renders the prefixed tag identically to the native namespaced tag', function (): void {
    $prefixed = Blade::render('<ui:card class="p-4">body</ui:card>');
    $native = Blade::render('<x-ui::card class="p-4">body</x-ui::card>');

    expect($prefixed)->toBe($native)
        ->and(trim($prefixed))->toContain('body');
});

it('renders self-closing tags without slot content', function (): void {
    expect(Blade::render('<ui:probe />'))->toMatch('/^<div\s*><\/div>$/');
});

it('renders body content as the default slot', function (): void {
    expect(Blade::render('<ui:probe>paired-body</ui:probe>'))
        ->toContain('>paired-body</div>');
});

it('passes arbitrary attributes through unchanged', function (): void {
    $html = Blade::render('<ui:probe id="email" data-test="mail" aria-label="Email" title="x" disabled />');

    expect($html)->toContain('id="email"')
        ->toContain('data-test="mail"')
        ->toContain('aria-label="Email"')
        ->toContain('title="x"')
        ->toContain('disabled="disabled"');
});

it('renders default and named slots in place', function (): void {
    $html = Blade::render('<ui:probe><x-slot:header>Title</x-slot:header>
Body</ui:probe>');

    expect($html)->toContain('<header>Title</header>')
        ->toContain('Body</div>');
});

it('resolves dot notation to the nested component view', function (): void {
    $html = Blade::render('<ui:probe.header />');

    expect($html)->toContain('probe-header')
        ->not->toContain('paired-body');
});

it('raises an identifying error for an unknown component', function (): void {
    expect(fn () => Blade::render('<ui:missing-card />'))
        ->toThrow(InvalidArgumentException::class, 'missing-card');
});

it('leaves unrelated markup untouched', function (): void {
    $markup = '<div>ui:button</div><br/> ui:button';

    expect(Blade::render($markup))->toBe($markup);
});

it('fails for a component listed in components.except', function (): void {
    config()->set('ui.components.except', ['probe']);
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    expect(fn () => Blade::render('<ui:probe>excluded</ui:probe>'))
        ->toThrow(InvalidArgumentException::class, 'UI component [probe]');
});

it('renders only the components listed in components.only', function (): void {
    config()->set('ui.components.only', ['probe']);
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    expect(Blade::render('<ui:probe>included</ui:probe>'))->toContain('included');

    expect(fn () => Blade::render('<ui:button />'))
        ->toThrow(InvalidArgumentException::class, 'UI component [button]');
});

it('renders each component once when the provider boots twice', function (): void {
    $provider = $this->app->getProvider(UiServiceProvider::class);

    expect($provider)->not->toBeNull();

    $provider->boot();

    $html = Blade::render('<ui:probe>idempotent</ui:probe>');

    expect(substr_count($html, '>idempotent</div>'))->toBe(1);
});
