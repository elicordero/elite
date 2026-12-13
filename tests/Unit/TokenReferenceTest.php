<?php

declare(strict_types=1);

/**
 * Guards against a variant class naming a token that is not defined, which
 * silently produces an unstyled element instead of failing.
 */
it('only references tokens that exist in the stylesheet', function (): void {
    $tokens = (string) file_get_contents(dirname(__DIR__, 2).'/resources/css/tokens.css');

    preg_match_all('/--ui-([a-z0-9-]+):/', $tokens, $defined);

    $known = array_unique($defined[1]);

    expect($known)->not->toBeEmpty();

    $config = (string) file_get_contents(dirname(__DIR__, 2).'/config/ui.php');

    preg_match_all('/(?:bg|text|border|ring|from|via|to|fill|stroke)-ui-([a-z0-9-]+)/', $config, $used);

    foreach (array_unique($used[1]) as $token) {
        // Opacity modifiers such as bg-ui-primary/90 end the match at the token.
        expect($known)->toContain($token);
    }
});
