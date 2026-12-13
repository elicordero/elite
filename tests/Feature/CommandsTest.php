<?php

declare(strict_types=1);

use EliCordero\Ui\Support\ComponentRegistry;
use Illuminate\Support\Facades\Artisan;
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

it('reports detected versions and the css snippet', function (): void {
    $this->artisan('ui:install')
        ->expectsOutputToContain(PHP_VERSION)
        ->expectsOutputToContain(app()->version())
        ->expectsOutputToContain('Livewire')
        ->expectsOutputToContain('Tailwind')
        ->expectsOutputToContain('@import "tailwindcss";')
        ->expectsOutputToContain('@import "../../vendor/elicordero/laravel-ui/resources/css/ui.css";')
        ->expectsOutputToContain('@source "../../vendor/elicordero/laravel-ui/resources/views";')
        ->expectsOutputToContain('@source "../../vendor/elicordero/laravel-ui/config/ui.php";')
        ->assertSuccessful();
});

it('writes no application file without the publish flag', function (): void {
    $this->artisan('ui:install')->assertSuccessful();

    expect(file_exists(config_path('ui.php')))->toBeFalse()
        ->and(is_dir(lang_path('vendor/ui')))->toBeFalse()
        ->and(is_dir(public_path('vendor/laravel-ui')))->toBeFalse();
});

it('publishes the configuration only when asked', function (): void {
    $this->artisan('ui:install', ['--publish' => true])->assertSuccessful();

    expect(file_exists(config_path('ui.php')))->toBeTrue()
        ->and((string) file_get_contents(config_path('ui.php')))->toContain("'prefix' => 'eli'")
        ->and(file_exists(lang_path('vendor/ui/en/messages.php')))->toBeFalse()
        ->and(is_dir(public_path('vendor/laravel-ui')))->toBeFalse();
});

it('says so when no components are registered', function (): void {
    $this->app->instance(ComponentRegistry::class, new ComponentRegistry('ui', [__DIR__.'/missing-components']));

    $this->artisan('ui:components')
        ->expectsOutputToContain('No components registered')
        ->assertSuccessful();
});

it('lists registered components with their state', function (): void {
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    $exitCode = Artisan::call('ui:components');
    $output = Artisan::output();

    expect($exitCode)->toBe(0)
        ->and($output)->toContain('card')
        ->and($output)->toContain('enabled');
});

it('lists a disabled component as disabled', function (): void {
    config()->set('ui.components.except', ['card']);

    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    $exitCode = Artisan::call('ui:components');
    $output = Artisan::output();

    expect($exitCode)->toBe(0)
        ->and($output)->toContain('card')
        ->and($output)->toContain('disabled');
});

it('reports the package version and the effective configuration', function (): void {
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    $exitCode = Artisan::call('ui:about');
    $output = Artisan::output();

    expect($exitCode)->toBe(0)
        ->and($output)->toContain('elicordero/laravel-ui')
        ->and($output)->toContain('Version')
        ->and($output)->toContain('ui')
        ->and($output)->toContain('neutral')
        ->and($output)->toContain('class')
        ->and($output)->toContain('concat')
        ->and($output)->toMatch('/Components[^\n]*[0-9]+/');
});
