<?php

declare(strict_types=1);

use EliCordero\Ui\Support\ThemeManager;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;

beforeEach(function (): void {
    File::delete(config_path('ui.php'));
});

afterEach(function (): void {
    File::delete(config_path('ui.php'));
});

it('applies its defaults when no config file is published', function (): void {
    expect(config('ui.prefix'))->toBe('eli')
        ->and(config('ui.theme'))->toBe('neutral')
        ->and(config('ui.dark_mode'))->toBe('class')
        ->and(config('ui.merge.driver'))->toBe('concat')
        ->and(config('ui.components.only'))->toBeNull()
        ->and(config('ui.components.except'))->toBe([])
        ->and(app(ThemeManager::class)->current())->toBe('neutral');
});

it('lets a published value take effect', function (): void {
    $this->artisan('vendor:publish', ['--tag' => 'ui-config', '--force' => true])->assertSuccessful();

    $published = (string) file_get_contents(config_path('ui.php'));
    file_put_contents(config_path('ui.php'), str_replace("'theme' => 'neutral'", "'theme' => 'zinc'", $published));

    $this->refreshApplication();

    expect(config('ui.theme'))->toBe('zinc')
        ->and(app(ThemeManager::class)->current())->toBe('zinc');
});

it('lets an application component override a packaged component', function (): void {
    $directory = resource_path('views/eli');

    File::ensureDirectoryExists($directory);
    File::put($directory.'/card.blade.php', '<span>app card</span>');

    try {
        $this->refreshApplication();

        expect(Blade::render('<ui:card />'))->toBe('<span>app card</span>');
    } finally {
        File::deleteDirectory($directory);
    }
});
it('renders the eli prefix by default and keeps ui as an alias', function (): void {
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    expect(Blade::render('<eli:probe>eli-body</eli:probe>'))->toContain('eli-body')
        ->and(Blade::render('<ui:probe>ui-body</ui:probe>'))->toContain('ui-body')
        ->and(Blade::render('<x-eli::button>native</x-eli::button>'))->toContain('native');
});
