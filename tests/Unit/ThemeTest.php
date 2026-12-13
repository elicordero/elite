<?php

declare(strict_types=1);

use EliCordero\Ui\Support\ThemeManager;

function theme_themes_path(): string
{
    return dirname(__DIR__, 2).'/resources/css/themes';
}

it('accepts exactly the five supported themes', function (string $theme): void {
    $manager = new ThemeManager($theme, theme_themes_path());

    $manager->assertValid();

    expect($manager->current())->toBe($theme);
})->with(['neutral', 'zinc', 'slate', 'stone', 'gray']);

it('keeps the supported theme list stable', function (): void {
    expect(ThemeManager::THEMES)->toBe(['neutral', 'zinc', 'slate', 'stone', 'gray']);
});

it('rejects an unknown theme naming the allowed values', function (): void {
    $manager = new ThemeManager('purple', theme_themes_path());

    $manager->assertValid();
})->throws(InvalidArgumentException::class, 'neutral, zinc, slate, stone, gray');

it('reports exactly the shipped theme files as available', function (): void {
    $manager = new ThemeManager('neutral', theme_themes_path());

    expect($manager->available())->toBe(['neutral', 'zinc', 'slate', 'stone', 'gray']);

    foreach ($manager->available() as $theme) {
        expect(is_file(theme_themes_path().'/'.$theme.'.css'))->toBeTrue();
    }

    expect(glob(theme_themes_path().'/*.css'))->toHaveCount(5);
});

it('maps every supported theme to an existing file', function (string $theme): void {
    $manager = new ThemeManager($theme, theme_themes_path());

    expect(is_file($manager->path()))->toBeTrue();
})->with(['neutral', 'zinc', 'slate', 'stone', 'gray']);
