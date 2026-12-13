<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support;

/**
 * Rewrites the public <prefix:component> syntax into Blade's native
 * <x-prefix::component> form before Blade compiles component tags, so every
 * supported tag shape (props, slots, self-closing, dot notation) is handled
 * by Laravel's own component tag compiler.
 *
 * The configured prefix and the historical `ui` alias both resolve.
 */
final class TagPreprocessor
{
    public function __construct(private readonly ComponentRegistry $registry) {}

    public function __invoke(string $value): string
    {
        $prefixes = [$this->registry->prefix(), ...$this->registry->aliases()];

        $matchesAny = false;

        foreach ($prefixes as $prefix) {
            if (str_contains($value, $prefix.':')) {
                $matchesAny = true;

                break;
            }
        }

        if (! $matchesAny) {
            return $value;
        }

        $pattern = '/(<\/?)('.implode('|', array_map(
            static fn (string $prefix): string => preg_quote($prefix, '/'),
            $prefixes,
        )).'):([\w.\-:]*)/';

        return (string) preg_replace_callback(
            $pattern,
            function (array $matches): string {
                $name = $matches[3];

                $this->registry->assertEnabled($name);

                $target = $this->registry->hasOverride($name)
                    ? $this->registry->overridePrefix()
                    : $this->registry->prefix();

                return $matches[1].'x-'.$target.'::'.$name;
            },
            $value,
        );
    }
}
