<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

/**
 * Guards the README against drift: every documented usage snippet must
 * compile. Component-definition snippets (no `ui:` usage) are skipped.
 */
it('compiles every documented component usage snippet', function (): void {
    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    $readme = (string) file_get_contents(dirname(__DIR__, 2).'/README.md');

    preg_match_all('/```blade\n(.*?)```/s', $readme, $matches);

    $snippets = array_values(array_filter(
        $matches[1],
        fn (string $snippet): bool => str_contains($snippet, '<ui:') || str_contains($snippet, '@uiScripts'),
    ));

    expect($snippets)->not->toBeEmpty();

    foreach ($snippets as $snippet) {
        expect(Blade::render($snippet))->toBeString();
    }
});

it('documents the tags the provider actually registers', function (): void {
    $readme = (string) file_get_contents(dirname(__DIR__, 2).'/README.md');

    expect($readme)
        ->toContain('php artisan ui:install')
        ->toContain('php artisan ui:publish --tag=ui-config')
        ->toContain('@source "../../vendor/elicordero/laravel-ui/resources/views";')
        ->toContain('@source "../../vendor/elicordero/laravel-ui/config/ui.php";')
        ->toContain("__('ui::messages.close')")
        ->not->toContain('vendor:publish --tag="laravel-ui"')
        ->not->toContain('ui-focus-ring');
});
