<?php

declare(strict_types=1);

use EliCordero\Ui\Support\ComponentRegistry;

$skill = dirname(__DIR__, 2).'/resources/boost/skills/laravel-ui';

it('ships a boost skill with the front matter boost reads', function () use ($skill): void {
    $contents = (string) file_get_contents($skill.'/SKILL.md');

    expect($contents)->toStartWith("---\n")
        ->toMatch('/^name: laravel-ui$/m')
        ->toMatch('/^description: .{20,}$/m')
        ->and(basename($skill))->toBe('laravel-ui');
});

it('ships an always-on guideline', function (): void {
    $guideline = (string) file_get_contents(dirname(__DIR__, 2).'/resources/boost/guidelines/core.blade.php');

    expect($guideline)
        ->toContain('elicordero/laravel-ui')
        ->toContain('eli:')
        ->toContain('ui-dialog-open')
        ->and(substr_count($guideline, "\n"))->toBeLessThan(20);
});

it('links every reference file from the skill', function () use ($skill): void {
    $contents = (string) file_get_contents($skill.'/SKILL.md');

    foreach (glob($skill.'/references/*.md') ?: [] as $reference) {
        expect($contents)->toContain('references/'.basename($reference));
    }
});

it('documents every shipped component in the references', function () use ($skill): void {
    $references = '';

    foreach (glob($skill.'/references/*.md') ?: [] as $reference) {
        $references .= (string) file_get_contents($reference);
    }

    $roots = array_values(array_filter(
        app(ComponentRegistry::class)->names(),
        static fn (string $name): bool => ! str_contains($name, '.'),
    ));

    expect($roots)->not->toBeEmpty();

    foreach ($roots as $component) {
        expect($references)->toContain('## '.$component."\n");
    }
});

it('never documents a component that is not shipped', function () use ($skill): void {
    $shipped = app(ComponentRegistry::class)->names();

    foreach (glob($skill.'/references/*.md') ?: [] as $reference) {
        preg_match_all('/^## ([\w.-]+)$/m', (string) file_get_contents($reference), $matches);

        foreach ($matches[1] as $documented) {
            expect($shipped)->toContain($documented);
        }
    }
});
