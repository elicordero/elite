<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

it('marks the native select so its option list can follow the tokens', function (): void {
    $html = (string) Blade::render('<eli:select name="country"><option value="cr">Costa Rica</option></eli:select>');

    expect($html)->toContain('ui-select');
});

it('scopes the option rule to our own selects', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2).'/resources/css/components.css');

    expect($css)->toContain('.ui-select option')
        ->toContain('background-color: var(--ui-card)')
        ->toContain('color: var(--ui-foreground)');

    // A selector that starts with `option` would leak into a host's own selects.
    expect($css)->not->toMatch('/(^|\})\s*option\s*[,{]/m');
});
