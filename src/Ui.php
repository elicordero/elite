<?php

declare(strict_types=1);

namespace EliCordero\Ui;

use EliCordero\Ui\Support\ComponentRegistry;
use EliCordero\Ui\Support\VariantManager;

/**
 * Entry point for component views: class composition, prefix and the
 * client-behavior script tags.
 */
final class Ui
{
    public function __construct(
        private readonly VariantManager $variants,
        private readonly ComponentRegistry $registry,
    ) {}

    /**
     * @param  array<int|string, string|bool|null>  $extra
     */
    public function classes(string $component, ?string $variant = null, ?string $size = null, array $extra = []): string
    {
        return $this->variants->classes($component, $variant, $size, $extra);
    }

    public function prefix(): string
    {
        return $this->registry->prefix();
    }

    /**
     * The runtime first, then one file per widget, so a widget file always
     * finds window.Ui in place when it loads.
     *
     * @return list<string>
     */
    public function scripts(): array
    {
        $files = glob(dirname(__DIR__).'/resources/js/*.js') ?: [];

        $names = array_map(basename(...), $files);

        usort($names, fn (string $a, string $b): int => [$a !== 'ui.js', $a] <=> [$b !== 'ui.js', $b]);

        return $names;
    }

    /**
     * @return list<string>
     */
    public function scriptsUrls(): array
    {
        return array_map(fn (string $name): string => asset('vendor/laravel-ui/'.$name), $this->scripts());
    }

    public function scriptsUrl(): string
    {
        return (string) $this->scriptsUrls()[0];
    }

    public function scriptsTag(): string
    {
        return implode('', array_map(
            fn (string $url): string => '<script src="'.e($url).'" defer></script>',
            $this->scriptsUrls(),
        ));
    }
}
