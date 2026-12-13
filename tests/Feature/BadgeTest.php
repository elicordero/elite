<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function badgeTag(string $html): string
{
    preg_match('/<(?:span|a|button)\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function badgeClasses(string $html): string
{
    preg_match('/\bclass="([^"]*)"/', badgeTag($html), $matches);

    return $matches[1] ?? '';
}

it('renders the label inside an inline element', function (): void {
    $html = Blade::render('<ui:badge>New</ui:badge>');

    expect(badgeTag($html))->toStartWith('<span')
        ->and(badgeClasses($html))->toContain('inline-flex')
        ->and($html)->toContain('New');
});

it('defaults to solid, neutral, default size, square corners and a span', function (): void {
    $default = Blade::render('<ui:badge>New</ui:badge>');
    $explicit = Blade::render('<ui:badge variant="solid" color="neutral" size="default" as="span">New</ui:badge>');

    expect($default)->toBe($explicit)
        ->and(badgeClasses($default))->toContain('bg-ui-secondary')
        ->toContain('h-6')
        ->not->toContain('rounded-full');
});

it('renders pairwise distinct emphasis variants', function (): void {
    $solid = badgeClasses(Blade::render('<ui:badge variant="solid">Label</ui:badge>'));
    $soft = badgeClasses(Blade::render('<ui:badge variant="soft">Label</ui:badge>'));
    $outline = badgeClasses(Blade::render('<ui:badge variant="outline">Label</ui:badge>'));

    expect($solid)->toContain('bg-ui-secondary')
        ->and($soft)->toContain('bg-ui-muted')
        ->and($outline)->toContain('border-ui-border')
        ->and(array_unique([$solid, $soft, $outline]))->toHaveCount(3);
});

it('maps each color to its own background and foreground token pair', function (): void {
    $pairs = [
        'neutral' => ['bg-ui-secondary', 'text-ui-secondary-foreground'],
        'primary' => ['bg-ui-primary', 'text-ui-primary-foreground'],
        'success' => ['bg-ui-success', 'text-ui-success-foreground'],
        'warning' => ['bg-ui-warning', 'text-ui-warning-foreground'],
        'danger' => ['bg-ui-destructive', 'text-white'],
        'info' => ['bg-ui-info', 'text-ui-info-foreground'],
    ];

    $rendered = [];

    foreach ($pairs as $color => [$background, $foreground]) {
        $rendered[$color] = badgeClasses(Blade::render('<ui:badge color="'.$color.'">Label</ui:badge>'));

        expect($rendered[$color])
            ->toContain($background)
            ->toContain($foreground);
    }

    expect(array_unique($rendered))->toHaveCount(6);
});

it('rejects an unknown color naming the allowed values', function (): void {
    $message = '';

    try {
        Blade::render('<ui:badge color="purple">Label</ui:badge>');
    } catch (Throwable $exception) {
        $message = $exception->getMessage();
    }

    expect($message)->toContain('badge')
        ->toContain('purple')
        ->toContain('neutral')
        ->toContain('primary')
        ->toContain('success')
        ->toContain('warning')
        ->toContain('danger')
        ->toContain('info');
});

it('renders distinct padding and text size per size step', function (): void {
    $classes = [];

    foreach (['sm' => 'h-5', 'default' => 'h-6', 'lg' => 'h-7'] as $size => $token) {
        $classes[$size] = badgeClasses(Blade::render('<ui:badge size="'.$size.'">Label</ui:badge>'));

        expect($classes[$size])->toContain($token);
    }

    expect(array_unique(array_values($classes)))->toHaveCount(3);
});

it('defaults to the default size when omitted', function (): void {
    expect(badgeClasses(Blade::render('<ui:badge>Label</ui:badge>')))
        ->toBe(badgeClasses(Blade::render('<ui:badge size="default">Label</ui:badge>')))
        ->toContain('h-6');
});

it('toggles the pill radius with the rounded prop', function (): void {
    $square = badgeClasses(Blade::render('<ui:badge>Label</ui:badge>'));
    $pill = badgeClasses(Blade::render('<ui:badge rounded>Label</ui:badge>'));

    expect($square)->toContain('rounded-[var(--ui-radius-sm)]')
        ->not->toContain('rounded-full')
        ->and($pill)->toContain('rounded-full')
        ->not->toContain('rounded-[var(--ui-radius-sm)]');
});

it('renders an anchor in link mode forwarding the href', function (): void {
    $tag = badgeTag(Blade::render('<ui:badge as="a" href="/inbox">Inbox</ui:badge>'));

    expect($tag)->toStartWith('<a ')
        ->toContain('href="/inbox"');
});

it('renders a button in control mode', function (): void {
    $tag = badgeTag(Blade::render('<ui:badge as="button">Filter</ui:badge>'));

    expect($tag)->toStartWith('<button ')
        ->toContain('type="button"');
});

it('renders a decorative icon before the label and hides it from assistive technology', function (): void {
    $html = Blade::render("<ui:badge><x-slot:icon><svg data-icon=\"star\"></svg></x-slot:icon>\nFeatured</ui:badge>");

    expect(strpos($html, 'data-icon="star"'))->toBeLessThan(strpos($html, 'Featured'))
        ->and($html)->toMatch('/<span aria-hidden="true">\s*<svg data-icon="star"><\/svg>\s*<\/span>/');
});
