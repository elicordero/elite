<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * @return list<string>
 */
function liveLoadingTags(string $html): array
{
    preg_match_all('/<span\b[^>]*wire:loading[^>]*>/', $html, $matches);

    return $matches[0];
}

it('shows an indicator for a live input binding', function (): void {
    $tags = liveLoadingTags((string) Blade::render('<ui:input name="email" wire:model.live="email" />'));

    expect($tags)->toHaveCount(1)
        ->and($tags[0])
        ->toContain('wire:loading')
        ->toContain('wire:target="email"')
        ->toContain('aria-hidden="true"')
        ->toContain('ui-field-loading')
        ->not->toContain('role="status"');
});

it('shows nothing for a deferred binding', function (): void {
    $html = (string) Blade::render('<ui:input name="email" wire:model="email" />');

    expect($html)
        ->not->toContain('wire:loading')
        ->not->toContain('ui-field-loading');
});

it('shows an indicator for the blur and change modifiers', function (string $modifier): void {
    $tags = liveLoadingTags((string) Blade::render('<ui:input name="email" wire:model.'.$modifier.'="email" />'));

    expect($tags)->toHaveCount(1)
        ->and($tags[0])->toContain('wire:target="email"');
})->with(['live', 'blur', 'change']);

it('targets a dotted property verbatim', function (): void {
    $tags = liveLoadingTags((string) Blade::render('<ui:input name="email" wire:model.live="form.email" />'));

    expect($tags)->toHaveCount(1)
        ->and($tags[0])->toContain('wire:target="form.email"');
});

it('scopes the indicator to the bound property and keeps the control untouched', function (): void {
    $html = (string) Blade::render('<ui:input name="email" label="Email" wire:model.live="email" />');

    expect(liveLoadingTags($html))->toHaveCount(1)
        ->and($html)
        ->toContain('for="email"')
        ->toContain('wire:model.live="email"');

    preg_match('/<input\b[^>]*>/', $html, $input);

    expect($input[0] ?? '')
        ->not->toMatch('/\sdisabled(?=[\s>])/')
        ->not->toContain('wire:loading');
});

it('shows an indicator for the other live-bound controls', function (string $control): void {
    $tags = liveLoadingTags((string) Blade::render(
        '<'.$control.' name="email" wire:model.live="email">'.($control === 'ui:combobox' ? '<ui:combobox.option value="a" label="A" />' : '').'</'.$control.'>',
    ));

    expect($tags)->toHaveCount(1)
        ->and($tags[0])
        ->toContain('wire:target="email"')
        ->toContain('aria-hidden="true"');
})->with(['ui:textarea', 'ui:select', 'ui:combobox']);

it('leaves the markup untouched when no live binding exists', function (string $control): void {
    $strip = static fn (string $html): string => (string) preg_replace('/\swire:model="[^"]*"/', '', $html);

    $without = (string) Blade::render('<'.$control.' name="email" />');
    $deferred = (string) Blade::render('<'.$control.' name="email" wire:model="email" />');

    expect($strip($deferred))->toBe($strip($without))
        ->and($without)
        ->not->toContain('wire:loading')
        ->not->toContain('ui-field-loading')
        ->and($deferred)
        ->not->toContain('wire:loading')
        ->not->toContain('ui-field-loading');
})->with(['ui:input', 'ui:textarea', 'ui:select']);

it('never wraps or instruments a deferred combobox', function (): void {
    $html = (string) Blade::render(
        '<ui:combobox name="country" wire:model="country"><ui:combobox.option value="us" label="United States" /></ui:combobox>',
    );

    expect($html)
        ->not->toContain('wire:loading')
        ->not->toContain('ui-field-loading')
        ->not->toContain('relative inline-flex');
});

it('ships the loading primitive and stops it under reduced motion', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2).'/resources/css/components.css');

    expect($css)
        ->toContain('.ui-field-loading')
        ->toContain('animation: ui-spin var(--ui-duration-spin) linear infinite')
        ->toMatch('/@media \(prefers-reduced-motion: reduce\) \{\s*\.ui-field-loading \{\s*animation: none;/');
});
