<?php

declare(strict_types=1);

$cssPath = dirname(__DIR__, 2).'/resources/css';

$read = static fn (string $file): string => (string) file_get_contents($cssPath.'/'.$file);

it('declares the whole motion scale as tokens', function () use ($read): void {
    $animations = $read('animations.css');

    foreach (['instant', 'fast', 'base', 'slow', 'ambient'] as $step) {
        expect($animations)->toContain('--ui-duration-'.$step.':');
    }

    foreach (['standard', 'emphasized', 'entrance', 'exit'] as $ease) {
        expect($animations)->toContain('--ui-ease-'.$ease.':');
    }
});

it('keeps transition steps inside the quiet range', function () use ($read): void {
    $animations = $read('animations.css');

    preg_match('/--ui-duration-fast:\s*(\d+)ms/', $animations, $fast);
    preg_match('/--ui-duration-slow:\s*(\d+)ms/', $animations, $slow);

    expect((int) $fast[1])->toBe(150)
        ->and((int) $slow[1])->toBe(300);
});

it('collapses every duration under reduced motion', function () use ($read): void {
    $animations = $read('animations.css');

    $block = '';

    if (preg_match('/@media \(prefers-reduced-motion: reduce\) \{(.*?)\n\}/s', $animations, $matches)) {
        $block = $matches[1];
    }

    expect($block)->toContain('--ui-duration-fast: 0ms')
        ->toContain('--ui-duration-base: 0ms')
        ->toContain('--ui-duration-slow: 0ms')
        ->toContain('--ui-duration-ambient: 0ms');
});

it('prefixes every keyframe so it cannot collide with a host', function () use ($read): void {
    preg_match_all('/@keyframes ([a-z0-9-]+)/', $read('animations.css'), $matches);

    expect($matches[1])->not->toBeEmpty();

    foreach ($matches[1] as $name) {
        expect($name)->toStartWith('ui-');
    }
});

it('uses no literal time value outside the token declarations', function () use ($read): void {
    foreach (['animations.css', 'components.css'] as $file) {
        $css = $read($file);

        // Remove token declarations, then look for stray ms/s durations.
        $withoutTokens = (string) preg_replace('/--ui-duration-[a-z]+:\s*[0-9.]+m?s;/', '', $css);

        expect($withoutTokens)->not->toMatch('/\b\d+(\.\d+)?(ms|s)\b/');
    }
});

it('neutralizes every animation utility under reduced motion', function () use ($read): void {
    $components = $read('components.css');

    foreach (['ui-animate-in', 'ui-animate-out', 'ui-zoom-in', 'ui-zoom-out', 'ui-slide-in-top', 'ui-slide-in-right', 'ui-chart-line', 'ui-chart-bar', 'ui-skeleton-shimmer'] as $utility) {
        expect($components)->toContain('.'.$utility);
    }

    expect(substr_count($components, 'prefers-reduced-motion'))->toBeGreaterThanOrEqual(4);
});

it('animates native dialogs and their backdrop with discrete transitions', function () use ($read): void {
    $components = $read('components.css');

    expect($components)
        ->toContain('dialog.ui-surface')
        ->toContain('allow-discrete')
        ->toContain('@starting-style')
        ->toContain('dialog.ui-surface::backdrop')
        ->toContain("dialog.ui-surface[data-position='right']");
});
