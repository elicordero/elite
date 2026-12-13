<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function uiSkeletonRootTag(string $html): string
{
    preg_match('/<div\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function uiSkeletonClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', uiSkeletonRootTag($html), $matches);

    return $matches[1] ?? '';
}

it('renders distinct effects for shimmer and pulse', function (): void {
    $shimmer = uiSkeletonClasses(Blade::render('<ui:skeleton animate="shimmer" />'));
    $pulse = uiSkeletonClasses(Blade::render('<ui:skeleton animate="pulse" />'));

    expect($shimmer)
        ->not->toBe($pulse)
        ->toContain('bg-linear-to-r')
        ->and($pulse)->not->toContain('bg-linear-to-r');
});

it('neutralizes the animation when reduced motion is requested', function (): void {
    expect(uiSkeletonClasses(Blade::render('<ui:skeleton />')))
        ->toContain('motion-reduce:animate-none');
});

it('gives each line size its own height and defaults to base', function (): void {
    $base = uiSkeletonClasses(Blade::render('<ui:skeleton.line />'));
    $lg = uiSkeletonClasses(Blade::render('<ui:skeleton.line size="lg" />'));

    expect($base)
        ->toContain('h-4')
        ->and($lg)->toContain('h-6')
        ->and($base)->not->toBe($lg)
        ->and(uiSkeletonClasses(Blade::render('<ui:skeleton.line size="base" />')))->toBe($base);
});

it('hides the placeholder from assistive technology and announces no status', function (): void {
    $html = Blade::render('<ui:skeleton />');

    expect(uiSkeletonRootTag($html))->toContain('aria-hidden="true"');

    expect($html)
        ->not->toContain('role="status"')
        ->not->toContain('aria-live')
        ->not->toContain('aria-busy');

    expect(uiSkeletonRootTag(Blade::render('<ui:skeleton.line />')))
        ->toContain('aria-hidden="true"');
});
