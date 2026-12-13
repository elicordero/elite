<?php

declare(strict_types=1);

arch()->preset()->php();

arch()->preset()->security();

arch('it will not use dd(), ddd(), env(), or exit()')
    ->expect(['dd', 'ddd', 'env', 'exit'])
    ->each->not->toBeUsed();

arch('the package source declares strict types')
    ->expect('EliCordero\Ui')
    ->toUseStrictTypes();

arch('the package does not ship Livewire components')
    ->expect('EliCordero\Ui')
    ->not->toExtend('Livewire\Component');

arch('the package registers no routes or middleware of its own')
    ->expect('EliCordero\Ui')
    ->not->toUse(['Illuminate\Support\Facades\Route', 'Illuminate\Routing\Middleware']);

it('ships client code that never loads or starts Alpine', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__).'/resources/js/ui.js');

    expect($script)
        ->not->toContain('import ')
        ->not->toContain('Alpine.start')
        ->not->toContain('alpinejs')
        ->toContain('livewire:init');
});

it('ships no component class for a Blade view', function (): void {
    expect(is_dir(dirname(__DIR__).'/src/Components'))->toBeFalse();
});

it('declares variant data for every component that resolves classes', function (): void {
    $views = dirname(__DIR__).'/resources/views/components';
    $declared = array_keys((array) config('ui.variants'));

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($views, FilesystemIterator::SKIP_DOTS),
    );

    foreach ($iterator as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }

        $contents = (string) file_get_contents($file->getPathname());

        if (! preg_match_all("/classes\(\s*'([a-z-]+)'/", $contents, $matches)) {
            continue;
        }

        foreach (array_unique($matches[1]) as $component) {
            expect($declared)->toContain($component);
        }
    }
});

it('never hardcodes a color in a component view', function (): void {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(
            dirname(__DIR__).'/resources/views/components',
            FilesystemIterator::SKIP_DOTS,
        ),
    );

    foreach ($iterator as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }

        $contents = (string) file_get_contents($file->getPathname());

        expect($contents)->not->toMatch('/(?:fill|stroke|color|background-color)="#[0-9a-fA-F]{3,8}"/');
    }
});

it('only uses widgets the runtime actually registers', function (): void {
    $registered = [];

    foreach (glob(dirname(__DIR__).'/resources/js/*.js') ?: [] as $script) {
        preg_match_all("/Ui\.register\('(\w+)'/", (string) file_get_contents($script), $matches);

        $registered = array_merge($registered, $matches[1]);
    }

    $used = [];

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(dirname(__DIR__).'/resources/views/components', FilesystemIterator::SKIP_DOTS),
    );

    foreach ($iterator as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }

        preg_match_all('/x-data="(ui[A-Z]\w*)\(/', (string) file_get_contents($file->getPathname()), $matches);

        $used = array_merge($used, $matches[1]);
    }

    expect($used)->not->toBeEmpty();

    foreach (array_unique($used) as $widget) {
        expect($registered)->toContain($widget);
    }
});

it('never renders a dialog open attribute from the server', function (): void {
    foreach (['dialog', 'sheet', 'drawer'] as $component) {
        $view = (string) file_get_contents(dirname(__DIR__).'/resources/views/components/'.$component.'.blade.php');

        expect($view)->not->toMatch('/<dialog[^>]*\sopen[\s>=]/');
    }
});

it('never renders a canvas element', function (): void {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator(dirname(__DIR__).'/resources/views/components', FilesystemIterator::SKIP_DOTS),
    );

    foreach ($iterator as $file) {
        if (! str_ends_with($file->getFilename(), '.blade.php')) {
            continue;
        }

        expect((string) file_get_contents($file->getPathname()))->not->toContain('<canvas');
    }
});
