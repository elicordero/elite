<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support;

use InvalidArgumentException;

/**
 * A static stylesheet cannot switch palettes, so the effective palette is
 * whichever theme file the host imports. This class validates the configured
 * default and points at the matching file.
 */
final class ThemeManager
{
    public const array THEMES = ['neutral', 'zinc', 'slate', 'stone', 'gray'];

    public function __construct(
        private readonly string $theme,
        private readonly string $themesPath,
    ) {}

    public function current(): string
    {
        return $this->theme;
    }

    /**
     * @return list<string>
     */
    public function available(): array
    {
        $themes = [];

        foreach (self::THEMES as $theme) {
            if (is_file($this->pathTo($theme))) {
                $themes[] = $theme;
            }
        }

        return $themes;
    }

    public function path(): string
    {
        return $this->pathTo($this->theme);
    }

    public function assertValid(): void
    {
        if (in_array($this->theme, self::THEMES, true)) {
            return;
        }

        throw new InvalidArgumentException(sprintf(
            'UI theme [%s] is not supported. Allowed themes: %s.',
            $this->theme,
            implode(', ', self::THEMES),
        ));
    }

    private function pathTo(string $theme): string
    {
        return $this->themesPath.'/'.$theme.'.css';
    }
}
