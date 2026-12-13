<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function cardSurfaceTag(string $html): string
{
    preg_match('/<div\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function cardSurfaceClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', cardSurfaceTag($html), $matches);

    return $matches[1] ?? '';
}

it('renders the default slot inside a single token-driven surface', function (): void {
    $html = Blade::render('<ui:card>Body</ui:card>');
    $classes = cardSurfaceClasses($html);

    expect($classes)->toContain('bg-ui-card')
        ->toContain('border-ui-border')
        ->toContain('rounded-[var(--ui-radius-lg)]')
        ->and($html)->toMatch('/>\s*Body\s*<\/div>/')
        ->and($html)->toContain('var(--ui-')
        ->not->toMatch('/#[0-9a-fA-F]{3,8}\b/');
});

it('defaults to the raised variant', function (): void {
    $default = Blade::render('<ui:card>Body</ui:card>');
    $explicit = Blade::render('<ui:card variant="raised">Body</ui:card>');

    expect(cardSurfaceClasses($default))->toBe(cardSurfaceClasses($explicit))
        ->toContain('bg-ui-card')
        ->toContain('shadow-sm');
});

it('applies a pairwise distinct surface class list per variant', function (): void {
    $expected = [
        'raised' => 'bg-ui-card',
        'muted' => 'bg-ui-muted',
        'soft' => 'bg-ui-card/60',
        'outline' => 'bg-transparent',
        'filled' => 'bg-ui-secondary',
    ];

    $rendered = [];

    foreach ($expected as $variant => $token) {
        $rendered[$variant] = cardSurfaceClasses(Blade::render('<ui:card variant="'.$variant.'">Body</ui:card>'));

        expect($rendered[$variant])->toContain($token);
    }

    expect(array_unique($rendered))->toHaveCount(5);
});

it('applies the declared size classes for all four steps', function (): void {
    $sizes = (array) config('ui.variants.card.sizes');

    expect($sizes)->toHaveCount(4);

    foreach ($sizes as $size => $tokens) {
        expect(cardSurfaceClasses(Blade::render('<ui:card size="'.$size.'">Body</ui:card>')))
            ->toContain($tokens);
    }
});

it('defaults to the md size', function (): void {
    expect(cardSurfaceClasses(Blade::render('<ui:card>Body</ui:card>')))
        ->toBe(cardSurfaceClasses(Blade::render('<ui:card size="md">Body</ui:card>')));
});

it('renders header, body and footer in order', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:card>
            <x-slot:header>
                <ui:card.heading level="2">Title</ui:card.heading>
                <ui:card.description>Subtitle</ui:card.description>
            </x-slot:header>
            Body
            <x-slot:footer>Footer</x-slot:footer>
        </ui:card>
        BLADE);

    expect(strpos($html, 'Title'))->toBeLessThan(strpos($html, 'Subtitle'))
        ->and(strpos($html, 'Subtitle'))->toBeLessThan(strpos($html, 'Body'))
        ->and(strpos($html, 'Body'))->toBeLessThan(strpos($html, 'Footer'));
});

it('renders only the parts that were provided', function (): void {
    $html = Blade::render('<ui:card>Body</ui:card>');

    expect($html)->not->toContain('ui-card-header')
        ->not->toContain('ui-card-footer')
        ->toContain('Body');
});

it('renders the heading element matching the level and defaults to three', function (): void {
    $second = Blade::render('<ui:card.heading level="2">Title</ui:card.heading>');
    $default = Blade::render('<ui:card.heading>Title</ui:card.heading>');

    expect($second)->toMatch('/<h2\b/')
        ->toContain('</h2>')
        ->not->toContain('<h3')
        ->and($default)->toMatch('/<h3\b/')
        ->toContain('</h3>')
        ->not->toContain('<h2');
});

it('keeps every surface color token-driven', function (): void {
    foreach (['raised', 'muted', 'soft', 'outline', 'filled'] as $variant) {
        $html = Blade::render('<ui:card variant="'.$variant.'">Body</ui:card>');

        expect($html)->toContain('ui-')
            ->not->toMatch('/#[0-9a-fA-F]{3,8}\b/')
            ->not->toMatch('/\b(?:bg|text|border)-(?:red|green|blue|yellow|slate|gray|zinc)[-0-9]/');
    }
});
