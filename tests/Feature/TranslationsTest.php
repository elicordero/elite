<?php

declare(strict_types=1);

use Illuminate\Support\Facades\File;

$keys = [
    'close',
    'previous',
    'next',
    'loading',
    'required',
    'optional',
    'error',
    'search',
    'no_results',
    'select_placeholder',
    'toggle_sidebar',
    'open_menu',
    'breadcrumb',
    'pagination_label',
    'show_password',
    'hide_password',
];

afterEach(function (): void {
    File::deleteDirectory(lang_path('vendor/ui'));
});

it('ships the same keys in english and spanish', function () use ($keys): void {
    $english = require dirname(__DIR__, 2).'/lang/en/messages.php';
    $spanish = require dirname(__DIR__, 2).'/lang/es/messages.php';

    expect(array_keys($english))->toBe($keys)
        ->and(array_keys($spanish))->toBe($keys);
});

it('resolves every shared string in both locales', function () use ($keys): void {
    foreach (['en', 'es'] as $locale) {
        app()->setLocale($locale);

        foreach ($keys as $key) {
            expect(__('ui::messages.'.$key))->not->toBe('ui::messages.'.$key);
        }
    }
});

it('resolves the locale specific values', function (): void {
    app()->setLocale('en');
    expect(__('ui::messages.close'))->toBe('Close')
        ->and(__('ui::messages.no_results'))->toBe('No results found');

    app()->setLocale('es');
    expect(__('ui::messages.close'))->toBe('Cerrar')
        ->and(__('ui::messages.no_results'))->toBe('No se encontraron resultados');
});

it('prefers an application override over the package default', function (): void {
    File::ensureDirectoryExists(lang_path('vendor/ui/en'));
    file_put_contents(
        lang_path('vendor/ui/en/messages.php'),
        "<?php\n\nreturn ['close' => 'Close from the application'];\n",
    );

    app('translator')->setLoaded([]);
    app()->setLocale('en');

    expect(__('ui::messages.close'))->toBe('Close from the application')
        ->and(__('ui::messages.next'))->toBe('Next');
});
