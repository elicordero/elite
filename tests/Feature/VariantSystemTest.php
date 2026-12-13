<?php

declare(strict_types=1);

use EliCordero\Ui\Ui;

it('applies the declared variant and size classes', function (): void {
    $classes = app(Ui::class)->classes('button', 'outline', 'lg');

    expect($classes)->toContain('inline-flex')
        ->toContain('border-ui-border')
        ->toContain('h-10')
        ->not->toContain('h-9');
});

it('applies declared defaults when no variant or size is given', function (): void {
    $defaults = app(Ui::class)->classes('button');

    expect($defaults)->toBe(app(Ui::class)->classes('button', 'outline', 'base'))
        ->toContain('border-ui-border')
        ->toContain('h-9');
});

it('rejects a variant declared for another component', function (): void {
    expect(app(Ui::class)->classes('button', 'outline'))->toContain('border-ui-border');

    expect(fn () => app(Ui::class)->classes('separator', 'outline'))
        ->toThrow(InvalidArgumentException::class, 'separator');
});

it('rejects an unknown variant naming the component and allowed values', function (): void {
    $message = '';

    try {
        app(Ui::class)->classes('button', 'ghosty');
    } catch (InvalidArgumentException $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('button')
        ->toContain('ghosty')
        ->toContain('outline');
});

it('rejects an unknown size naming the component and allowed values', function (): void {
    $message = '';

    try {
        app(Ui::class)->classes('button', null, 'huge');
    } catch (InvalidArgumentException $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('button')
        ->toContain('huge')
        ->toContain('base');
});

it('keeps the caller class last', function (): void {
    $classes = app(Ui::class)->classes('button', 'outline', 'sm', ['caller-class']);

    expect($classes)->toEndWith('caller-class')
        ->and(strpos($classes, 'inline-flex'))->toBeLessThan(strpos($classes, 'border-ui-border'))
        ->and(strpos($classes, 'border-ui-border'))->toBeLessThan(strpos($classes, 'caller-class'));
});

it('composes an identical class list on repeated resolution', function (): void {
    $first = app(Ui::class)->classes('button', 'outline', 'sm', ['caller-class']);
    $second = app(Ui::class)->classes('button', 'outline', 'sm', ['caller-class']);

    $tokens = preg_split('/\s+/', trim($first)) ?: [];

    expect($second)->toBe($first)
        ->and(array_unique($tokens))->toHaveCount(count($tokens));
});

it('renders base classes and a caller class for a base-only component', function (): void {
    expect(app(Ui::class)->classes('separator', null, null, ['caller-class']))
        ->toBe('bg-ui-border caller-class');
});

it('accepts a host-added variant from configuration', function (): void {
    config()->set('ui.variants.card', [
        'base' => 'card-base',
        'defaults' => ['variant' => 'custom'],
        'variants' => ['custom' => 'card-custom'],
    ]);

    expect(app(Ui::class)->classes('card', 'custom'))
        ->toContain('card-base')
        ->toContain('card-custom');
});
