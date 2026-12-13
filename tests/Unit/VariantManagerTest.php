<?php

declare(strict_types=1);

use EliCordero\Ui\Support\Mergers\ConcatenationMerger;
use EliCordero\Ui\Support\VariantManager;

function uiTestVariants(): VariantManager
{
    return new VariantManager([
        'button' => [
            'base' => 'btn-base',
            'defaults' => ['variant' => 'solid', 'size' => 'md'],
            'variants' => ['solid' => 'btn-solid', 'outline' => 'btn-outline'],
            'sizes' => ['sm' => 'btn-sm', 'md' => 'btn-md'],
        ],
        'separator' => [
            'base' => 'sep-base',
        ],
    ], new ConcatenationMerger);
}

it('applies the declared variant and size classes', function (): void {
    expect(uiTestVariants()->classes('button', 'outline', 'sm'))
        ->toBe('btn-base btn-outline btn-sm');
});

it('applies the declared defaults when none is given', function (): void {
    expect(uiTestVariants()->classes('button'))->toBe('btn-base btn-solid btn-md');
});

it('rejects a variant declared for another component', function (): void {
    expect(uiTestVariants()->classes('button', 'solid'))->toBe('btn-base btn-solid btn-md');

    expect(fn () => uiTestVariants()->classes('separator', 'solid'))
        ->toThrow(InvalidArgumentException::class, 'separator');
});

it('rejects an unknown variant naming the component and allowed values', function (): void {
    $message = '';

    try {
        uiTestVariants()->classes('button', 'ghost');
    } catch (InvalidArgumentException $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('button')
        ->toContain('ghost')
        ->toContain('solid')
        ->toContain('outline');
});

it('rejects an unknown size naming the component and allowed values', function (): void {
    $message = '';

    try {
        uiTestVariants()->classes('button', null, 'xl');
    } catch (InvalidArgumentException $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('button')
        ->toContain('xl')
        ->toContain('sm')
        ->toContain('md');
});

it('places the caller class after base, variant and size', function (): void {
    expect(uiTestVariants()->classes('button', 'outline', 'sm', ['caller']))
        ->toBe('btn-base btn-outline btn-sm caller');
});

it('produces byte-identical output with no duplicate tokens on repeated resolution', function (): void {
    $first = uiTestVariants()->classes('button', 'outline', 'sm', ['caller']);
    $second = uiTestVariants()->classes('button', 'outline', 'sm', ['caller']);

    $tokens = preg_split('/\s+/', trim($first)) ?: [];

    expect($second)->toBe($first)
        ->and(array_unique($tokens))->toHaveCount(count($tokens));
});

it('renders base classes and a caller class for a base-only component', function (): void {
    expect(uiTestVariants()->classes('separator', null, null, ['caller']))
        ->toBe('sep-base caller');
});
