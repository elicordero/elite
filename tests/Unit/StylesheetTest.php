<?php

declare(strict_types=1);

/*
 * Text-level contract checks for the shipped stylesheets. These intentionally
 * parse the CSS as plain text: the guarantee is about what the package ships,
 * independent of any Tailwind build.
 */

const STYLESHEET_COLOR_TOKENS = [
    'background',
    'foreground',
    'card',
    'card-foreground',
    'popover',
    'popover-foreground',
    'primary',
    'primary-foreground',
    'secondary',
    'secondary-foreground',
    'muted',
    'muted-foreground',
    'accent',
    'accent-foreground',
    'destructive',
    'success',
    'success-foreground',
    'warning',
    'warning-foreground',
    'info',
    'info-foreground',
    'border',
    'input',
    'ring',
];

const STYLESHEET_THEMES = ['neutral', 'zinc', 'slate', 'stone', 'gray'];

const STYLESHEET_SEMANTIC_TOKENS = ['success', 'warning', 'info'];

const STYLESHEET_SEMANTIC_HUE_GAP = 30.0;

function stylesheet_root(): string
{
    return dirname(__DIR__, 2).'/resources/css';
}

function stylesheet_read(string $relative): string
{
    $path = stylesheet_root().'/'.$relative;

    expect(is_file($path))->toBeTrue("Missing stylesheet [$path].");

    return (string) file_get_contents($path);
}

function stylesheet_strip_comments(string $css): string
{
    return (string) preg_replace('~/\*.*?\*/~s', '', $css);
}

function stylesheet_block(string $css, string $selector): string
{
    preg_match('~'.preg_quote($selector, '~').'\s*\{(.*?)\}~s', $css, $matches);

    return $matches[1] ?? '';
}

/**
 * @return list<string>
 */
function stylesheet_shipped_files(): array
{
    $files = ['ui.css', 'tokens.css', 'components.css', 'animations.css'];

    foreach (STYLESHEET_THEMES as $theme) {
        $files[] = 'themes/'.$theme.'.css';
    }

    return $files;
}

/**
 * Parse an `oklch(L C H)` declaration out of a selector block.
 *
 * @return array{0: float, 1: float, 2: float}
 */
function stylesheet_oklch(string $css, string $selector, string $token): array
{
    $block = stylesheet_block($css, $selector);
    $matched = preg_match(
        '~--ui-'.preg_quote($token, '~').'\s*:\s*oklch\(\s*([0-9.]+)\s+([0-9.]+)\s+([0-9.]+)\s*\)~',
        $block,
        $matches,
    );

    expect($matched)->toBe(1, "Missing OKLCH [$token] in [$selector].");

    return [(float) $matches[1], (float) $matches[2], (float) $matches[3]];
}

function stylesheet_hue_gap(float $a, float $b): float
{
    $gap = abs($a - $b) % 360;

    return $gap > 180 ? 360 - $gap : $gap;
}

function stylesheet_linear_channel(float $value): float
{
    return max(0.0, min(1.0, $value));
}

/**
 * WCAG relative luminance of an OKLCH color, used to prove pair contrast.
 *
 * @param  array{0: float, 1: float, 2: float}  $oklch
 */
function stylesheet_luminance(array $oklch): float
{
    [$lightness, $chroma, $hue] = $oklch;

    $radians = deg2rad($hue);
    $a = $chroma * cos($radians);
    $b = $chroma * sin($radians);

    $l = ($lightness + 0.3963377774 * $a + 0.2158037573 * $b) ** 3;
    $m = ($lightness - 0.1055613458 * $a - 0.0638541728 * $b) ** 3;
    $s = ($lightness - 0.0894841775 * $a - 1.2914855480 * $b) ** 3;

    $red = stylesheet_linear_channel(4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s);
    $green = stylesheet_linear_channel(-1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s);
    $blue = stylesheet_linear_channel(-0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s);

    return 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
}

/**
 * @param  array{0: float, 1: float, 2: float}  $a
 * @param  array{0: float, 1: float, 2: float}  $b
 */
function stylesheet_contrast(array $a, array $b): float
{
    $first = stylesheet_luminance($a);
    $second = stylesheet_luminance($b);

    return (max($first, $second) + 0.05) / (min($first, $second) + 0.05);
}

/**
 * @return list<string>
 */
function stylesheet_token_files(): array
{
    return ['tokens.css', ...array_map(
        static fn (string $theme): string => 'themes/'.$theme.'.css',
        STYLESHEET_THEMES,
    )];
}

it('imports the three layers from the entrypoint', function (): void {
    $ui = stylesheet_read('ui.css');

    foreach (['tokens', 'components', 'animations'] as $layer) {
        expect($ui)->toMatch('~@import\s+["\']\./'.$layer.'\.css["\']~');
    }
});

it('never re-imports tailwindcss or preflight', function (): void {
    foreach (stylesheet_shipped_files() as $file) {
        $css = stylesheet_strip_comments(stylesheet_read($file));

        expect($css)->not->toMatch('~@import[^;]*tailwindcss~i', "ui re-import in [$file].");
        expect($css)->not->toMatch('~preflight~i', "preflight reference in [$file].");
        expect($css)->not->toMatch('~@tailwind\s~', "tailwind core directive in [$file].");
    }
});

it('declares no custom property outside the ui namespace', function (): void {
    foreach (stylesheet_shipped_files() as $file) {
        $css = stylesheet_strip_comments(stylesheet_read($file));

        preg_match_all('/(--[a-z0-9-]+)\s*:/', $css, $matches);

        foreach ($matches[1] as $property) {
            $namespaced = str_starts_with($property, '--ui-')
                || str_starts_with($property, '--color-ui-');

            if (! $namespaced) {
                $this->fail("Unprefixed custom property [$property] declared in [$file].");
            }
        }
    }
});

it('defines every contract color token in tokens.css for light and dark', function (): void {
    $css = stylesheet_read('tokens.css');

    $root = stylesheet_block($css, ':root');
    $dark = stylesheet_block($css, '.dark');

    foreach (STYLESHEET_COLOR_TOKENS as $token) {
        expect($root)->toMatch('~--ui-'.preg_quote($token, '~').'\s*:~', "Missing light token [$token].");
        expect($dark)->toMatch('~--ui-'.preg_quote($token, '~').'\s*:~', "Missing dark token [$token].");
    }
});

it('defines every contract color token in each theme for light and dark', function (): void {
    foreach (STYLESHEET_THEMES as $theme) {
        $css = stylesheet_read('themes/'.$theme.'.css');
        $root = stylesheet_block($css, ':root');
        $dark = stylesheet_block($css, '.dark');

        foreach (STYLESHEET_COLOR_TOKENS as $token) {
            expect($root)->toMatch('~--ui-'.preg_quote($token, '~').'\s*:~', "Missing light token [$token] in [$theme].");
            expect($dark)->toMatch('~--ui-'.preg_quote($token, '~').'\s*:~', "Missing dark token [$token] in [$theme].");
        }
    }
});

it('authors every color value in oklch', function (): void {
    $pattern = '~--ui-('.implode('|', array_map(
        static fn (string $token): string => preg_quote($token, '~'),
        STYLESHEET_COLOR_TOKENS,
    )).')\s*:\s*([^;]+);~';

    foreach (stylesheet_shipped_files() as $file) {
        $css = stylesheet_strip_comments(stylesheet_read($file));

        preg_match_all($pattern, $css, $matches, PREG_SET_ORDER);

        foreach ($matches as $declaration) {
            $value = trim($declaration[2]);

            expect($value)->toStartWith('oklch(', "Non-OKLCH color [$value] in [$file].");
            expect($value)->not->toMatch('~#[0-9a-fA-F]{3,8}~', "Hex color [$value] in [$file].");
            expect($value)->not->toMatch('~rgba?\(~i', "rgb color [$value] in [$file].");
            expect($value)->not->toMatch('~hsla?\(~i', "hsl color [$value] in [$file].");
        }
    }
});

it('contains no hex, rgb or hsl color anywhere in the shipped stylesheets', function (): void {
    foreach (stylesheet_shipped_files() as $file) {
        $css = stylesheet_strip_comments(stylesheet_read($file));

        expect($css)->not->toMatch('~#[0-9a-fA-F]{3,8}~', "Hex color in [$file].");
        expect($css)->not->toMatch('~rgba?\(~i', "rgb color in [$file].");
        expect($css)->not->toMatch('~hsla?\(~i', "hsl color in [$file].");
    }
});

it('keeps the five theme files distinct', function (): void {
    $hashes = [];

    foreach (STYLESHEET_THEMES as $theme) {
        $hashes[$theme] = sha1((string) file_get_contents(stylesheet_root().'/themes/'.$theme.'.css'));
    }

    expect(array_unique($hashes))->toHaveCount(5);
});

it('keeps semantic colors on distinct hues in every theme and appearance', function (): void {
    $chromatic = [...STYLESHEET_SEMANTIC_TOKENS, 'destructive'];

    foreach (stylesheet_token_files() as $file) {
        $css = stylesheet_read($file);

        foreach ([':root', '.dark'] as $selector) {
            $hues = [];
            $chromas = [];

            foreach ($chromatic as $token) {
                [$lightness, $chroma, $hue] = stylesheet_oklch($css, $selector, $token);
                $hues[$token] = $hue;
                $chromas[$token] = $chroma;
            }

            $pairs = [];
            foreach ($hues as $left => $leftHue) {
                foreach ($hues as $right => $rightHue) {
                    if ($left >= $right) {
                        continue;
                    }

                    $pairs[] = [$left, $right, stylesheet_hue_gap($leftHue, $rightHue)];
                }
            }

            foreach ($pairs as [$left, $right, $gap]) {
                expect($gap)->toBeGreaterThanOrEqual(
                    STYLESHEET_SEMANTIC_HUE_GAP,
                    "Hues [$left] and [$right] are too close in [$file $selector].",
                );
            }

            [, $primaryChroma] = stylesheet_oklch($css, $selector, 'primary');
            expect($primaryChroma)->toBeLessThanOrEqual(
                0.05,
                "Primary is not neutral, so it could collide with a semantic hue in [$file $selector].",
            );

            foreach ($chromas as $token => $chroma) {
                expect($chroma)->toBeGreaterThanOrEqual(
                    0.10,
                    "Semantic [$token] is not chromatic in [$file $selector].",
                );
            }
        }
    }
});

it('pairs every semantic color with a readable foreground', function (): void {
    foreach (stylesheet_token_files() as $file) {
        $css = stylesheet_read($file);

        foreach ([':root', '.dark'] as $selector) {
            foreach (STYLESHEET_SEMANTIC_TOKENS as $token) {
                $color = stylesheet_oklch($css, $selector, $token);
                $foreground = stylesheet_oklch($css, $selector, $token.'-foreground');

                expect(stylesheet_contrast($color, $foreground))->toBeGreaterThanOrEqual(
                    4.5,
                    "Foreground on [$token] fails contrast in [$file $selector].",
                );
            }
        }
    }
});
