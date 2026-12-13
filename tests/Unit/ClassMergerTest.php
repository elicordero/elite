<?php

declare(strict_types=1);

use EliCordero\Ui\Support\ClassMerger;
use EliCordero\Ui\Support\Mergers\ConcatenationMerger;

final class ReverseClassMerger implements ClassMerger
{
    public function merge(array $classes): string
    {
        return 'merged:'.implode('|', $classes);
    }
}

it('keeps classes in order and removes exact duplicates', function (): void {
    expect((new ConcatenationMerger)->merge(['a', 'b', 'a', 'c']))->toBe('a b c');
});

it('splits multi-class strings and keeps precedence order', function (): void {
    expect((new ConcatenationMerger)->merge(['base one', 'two', 'base three']))
        ->toBe('base one two three');
});

it('returns an empty string for an empty list', function (): void {
    expect((new ConcatenationMerger)->merge([]))->toBe('');
});

it('uses the merger bound through the configured driver', function (): void {
    config()->set('ui.merge.driver', ReverseClassMerger::class);

    expect($this->app->make(ClassMerger::class)->merge(['a', 'b']))
        ->toBe('merged:a|b');
});

it('falls back to concatenation when no driver is configured', function (): void {
    config()->set('ui.merge.driver', null);

    $merger = $this->app->make(ClassMerger::class);

    expect($merger)->toBeInstanceOf(ConcatenationMerger::class)
        ->and($merger->merge(['a', 'a', 'b']))->toBe('a b');
});
