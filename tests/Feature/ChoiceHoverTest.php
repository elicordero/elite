<?php

declare(strict_types=1);

it('highlights combobox options on pointer hover', function (): void {
    $option = (string) config('ui.variants.combobox.option');
    $active = (string) config('ui.variants.combobox.option-active');

    expect($option)->toContain('hover:bg-ui-accent')
        ->toContain('hover:text-ui-accent-foreground')
        ->and($active)->toContain('bg-ui-accent')
        // Hover and the keyboard-active state must read as the same highlight.
        ->and($option)->toContain('bg-ui-accent');
});

it('highlights command items on pointer hover', function (): void {
    expect((string) config('ui.variants.command.item'))
        ->toContain('hover:bg-ui-accent')
        ->toContain('hover:text-ui-accent-foreground');
});

it('keeps pointer hover out of the keyboard active state', function (): void {
    $script = (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-combobox.js');

    expect($script)->not->toContain('mouseenter');
});
