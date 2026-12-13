<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

beforeEach(function (): void {
    File::delete(config_path('ui.php'));
    File::deleteDirectory(lang_path('vendor/ui'));
    File::deleteDirectory(public_path('vendor/laravel-ui'));
});

afterEach(function (): void {
    File::delete(config_path('ui.php'));
    File::deleteDirectory(lang_path('vendor/ui'));
    File::deleteDirectory(public_path('vendor/laravel-ui'));
});

it('publishes a single group by tag', function (): void {
    $this->artisan('ui:publish', ['--tag' => 'ui-lang'])
        ->expectsOutputToContain('ui-lang')
        ->assertSuccessful();

    expect(file_exists(lang_path('vendor/ui/en/messages.php')))->toBeTrue()
        ->and(file_exists(lang_path('vendor/ui/es/messages.php')))->toBeTrue()
        ->and(file_exists(config_path('ui.php')))->toBeFalse()
        ->and(is_dir(public_path('vendor/laravel-ui')))->toBeFalse();
});

it('publishes every group when no tag is given', function (): void {
    $this->artisan('ui:publish')
        ->expectsOutputToContain('ui-config')
        ->expectsOutputToContain('ui-lang')
        ->expectsOutputToContain('ui-assets')
        ->assertSuccessful();

    expect(file_exists(config_path('ui.php')))->toBeTrue()
        ->and(file_exists(lang_path('vendor/ui/en/messages.php')))->toBeTrue()
        ->and(is_dir(public_path('vendor/laravel-ui')))->toBeTrue();
});

it('does not overwrite an existing published file', function (): void {
    $this->artisan('ui:publish', ['--tag' => 'ui-config'])->assertSuccessful();

    file_put_contents(config_path('ui.php'), "<?php\n\n// locally modified\n");

    $this->artisan('ui:publish', ['--tag' => 'ui-config'])->assertSuccessful();

    expect((string) file_get_contents(config_path('ui.php')))->toContain('// locally modified');
});
