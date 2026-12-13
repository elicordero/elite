<?php

declare(strict_types=1);

use BladeUI\Icons\Exceptions\SvgNotFound;
use Illuminate\Support\Facades\Blade;

it('renders the settings icon as inline svg', function (): void {
    $html = Blade::render('<ui:icon name="settings" />');

    preg_match('/<path d="([^"]+)"/', svg('lucide-settings')->contents(), $matches);

    expect($html)
        ->toContain('<svg')
        ->toContain($matches[1]);
});

it('maps each size to its fixed step', function (): void {
    expect(Blade::render('<ui:icon name="settings" size="xs" />'))->toContain('size-4')
        ->and(Blade::render('<ui:icon name="settings" size="sm" />'))->toContain('size-5')
        ->and(Blade::render('<ui:icon name="settings" size="base" />'))->toContain('size-6')
        ->and(Blade::render('<ui:icon name="settings" size="lg" />'))->toContain('size-7')
        ->and(Blade::render('<ui:icon name="settings" />'))->toContain('size-6');
});

it('hides an unlabelled icon from assistive technology', function (): void {
    $html = Blade::render('<ui:icon name="settings" />');

    expect($html)
        ->toContain('aria-hidden="true"')
        ->not->toContain('aria-label');
});

it('exposes a labelled icon as an image', function (): void {
    $html = Blade::render('<ui:icon name="settings" label="Settings" />');

    expect($html)
        ->toContain('role="img"')
        ->toContain('aria-label="Settings"')
        ->not->toContain('aria-hidden');
});

it('merges the caller class without dropping the size', function (): void {
    $html = Blade::render('<ui:icon name="settings" size="sm" class="text-red-500" />');

    expect($html)
        ->toContain('text-red-500')
        ->toContain('size-5');
});

it('resolves an explicitly named set and fails for an unregistered one', function (): void {
    $explicit = Blade::render('<ui:icon name="settings" set="lucide" />');
    $default = Blade::render('<ui:icon name="settings" />');

    expect($explicit)->toBe($default);

    $failure = null;

    try {
        Blade::render('<ui:icon name="settings" set="acme" />');
    } catch (Throwable $exception) {
        $failure = $exception;
    }

    while ($failure?->getPrevious() !== null) {
        $failure = $failure->getPrevious();
    }

    expect($failure)->toBeInstanceOf(SvgNotFound::class);
});

it('throws when the name is unknown', function (): void {
    $failure = null;

    try {
        Blade::render('<ui:icon name="this-icon-does-not-exist" />');
    } catch (Throwable $exception) {
        $failure = $exception;
    }

    while ($failure?->getPrevious() !== null) {
        $failure = $failure->getPrevious();
    }

    expect($failure)->toBeInstanceOf(SvgNotFound::class);
});

it('inherits the surrounding text color without hardcoding one', function (): void {
    $html = Blade::render('<ui:icon name="settings" />');

    expect($html)
        ->not->toContain('fill="#')
        ->not->toContain('stroke="#')
        ->toContain('stroke="currentColor"');
});

it('rejects an unknown size naming the allowed values', function (): void {
    $failure = null;

    try {
        Blade::render('<ui:icon name="settings" size="huge" />');
    } catch (Throwable $exception) {
        $failure = $exception;
    }

    while ($failure?->getPrevious() !== null) {
        $failure = $failure->getPrevious();
    }

    expect($failure)
        ->toBeInstanceOf(InvalidArgumentException::class)
        ->and($failure->getMessage())
        ->toContain('icon')
        ->toContain('huge')
        ->toContain('xs')
        ->toContain('sm')
        ->toContain('base')
        ->toContain('lg');
});
