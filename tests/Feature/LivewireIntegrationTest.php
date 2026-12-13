<?php

declare(strict_types=1);

use EliCordero\Ui\Support\VariantManager;
use EliCordero\Ui\Tests\Fixtures\Livewire\BoundInput;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

beforeEach(function (): void {
    $this->app->register(LivewireServiceProvider::class);

    config()->set('ui.variants.input', [
        'base' => 'block w-full rounded-md border border-ui-border px-3 py-2',
    ]);

    $this->app->forgetInstance(VariantManager::class);

    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    $this->app['view']->addLocation(dirname(__DIR__).'/Fixtures/views');
});

function uiInputTag(string $html): string
{
    preg_match('/<input\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

it('forwards wire attributes verbatim to the input only', function (): void {
    $html = (string) Livewire::test(BoundInput::class)->html(true);
    $input = uiInputTag($html);

    expect($input)
        ->toContain('wire:model.live.blur="email"')
        ->toContain('wire:key="email-control"')
        ->toContain('wire:ignore')
        ->toContain('wire:transition');

    $outside = str_replace($input, '', $html);

    expect($outside)
        ->not->toContain('wire:model.live.blur')
        ->not->toContain('wire:key="email-control"')
        ->not->toContain('wire:ignore')
        ->not->toContain('wire:transition');
});

it('keeps model bindings on the control through a server-side update', function (): void {
    $component = Livewire::test(BoundInput::class);

    expect(uiInputTag((string) $component->html(true)))->toContain('value=""');

    $component->set('email', 'ada@example.com');

    $input = uiInputTag((string) $component->html(true));

    expect($input)
        ->toContain('value="ada@example.com"')
        ->toContain('wire:model.live.blur="email"');

    expect($component->get('email'))->toBe('ada@example.com');
});

it('reflects server validation errors on the control and clears them', function (): void {
    $component = Livewire::test(BoundInput::class)
        ->set('email', 'not-an-email')
        ->call('save');

    $message = (string) __('validation.email', ['attribute' => 'email']);
    $html = (string) $component->html(true);
    $input = uiInputTag($html);

    expect($input)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="email-error"');

    expect($html)
        ->toContain('id="email-error"')
        ->toContain($message);

    $component->set('email', 'ada@example.com')->call('save');

    $html = (string) $component->html(true);
    $input = uiInputTag($html);

    expect($input)
        ->not->toContain('aria-invalid')
        ->not->toContain('aria-describedby');

    expect($html)->not->toContain('id="email-error"');
});

it('renders the control once across re-renders', function (): void {
    $component = Livewire::test(BoundInput::class);

    expect(substr_count((string) $component->html(true), '<input'))->toBe(1);

    $component->set('email', 'one@example.com');

    expect(substr_count((string) $component->html(true), '<input'))->toBe(1);

    $component->call('$refresh');

    $html = (string) $component->html(true);

    expect(substr_count($html, '<input'))->toBe(1)
        ->and(substr_count($html, 'id="email"'))->toBe(1)
        ->and($html)->toContain('value="one@example.com"');
});
