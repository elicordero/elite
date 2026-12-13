<?php

declare(strict_types=1);

use EliCordero\Ui\Ui;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;

it('ships a dependency-free runtime that only hooks livewire:init', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui.js');

    expect($script)
        ->not->toContain('import ')
        ->not->toContain('Alpine.start')
        ->toContain("document.addEventListener('livewire:init'")
        ->toContain('__laravelUiBooted')
        ->and(substr_count($script, "document.addEventListener('livewire:init'"))->toBe(1);
});

it('hands widget registrations to alpine exactly once', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui.js');

    expect($script)
        ->toContain('window.Alpine.data')
        ->and(substr_count($script, 'Alpine.data'))->toBe(1);
});

it('never starts or bundles alpine from any shipped script', function (): void {
    foreach (glob(dirname(__DIR__, 2).'/resources/js/*.js') ?: [] as $file) {
        $script = (string) file_get_contents($file);

        expect($script)
            ->not->toContain('Alpine.start')
            ->not->toContain('import ')
            ->not->toContain('alpinejs');
    }
});

it('lists the runtime first, then one file per widget', function (): void {
    $ui = app(Ui::class);
    $scripts = $ui->scripts();

    expect($scripts[0])->toBe('ui.js')
        ->and($scripts)->toContain('ui.js');

    $urls = $ui->scriptsUrls();

    expect($urls)->toHaveCount(count($scripts))
        ->and($urls[0])->toContain('vendor/laravel-ui/ui.js');
});

it('renders one deferred tag per shipped script', function (): void {
    $html = Blade::render('@uiScripts');

    expect(substr_count($html, '<script'))->toBe(count(app(Ui::class)->scripts()))
        ->and($html)->toContain('vendor/laravel-ui/ui.js')
        ->and(substr_count($html, 'defer'))->toBe(count(app(Ui::class)->scripts()));
});

it('publishes the client scripts through the ui-assets tag', function (): void {
    $target = public_path('vendor/laravel-ui/ui.js');

    if (file_exists($target)) {
        unlink($target);
    }

    expect(file_exists($target))->toBeFalse();

    $exitCode = Artisan::call('vendor:publish', ['--tag' => 'ui-assets', '--force' => true]);

    expect($exitCode)->toBe(0)
        ->and(file_exists($target))->toBeTrue();
});
