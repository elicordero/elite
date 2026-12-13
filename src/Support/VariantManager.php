<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support;

use InvalidArgumentException;

final class VariantManager
{
    /**
     * @param  array<string, array{base?: string, defaults?: array{variant?: string, size?: string}, variants?: array<string, string>, sizes?: array<string, string>}>  $definitions
     */
    public function __construct(
        private readonly array $definitions,
        private readonly ClassMerger $merger,
    ) {}

    /**
     * @param  array<int|string, string|bool|null>  $extra
     */
    public function classes(string $component, ?string $variant = null, ?string $size = null, array $extra = []): string
    {
        $definition = $this->definitions[$component] ?? [];
        $variants = $definition['variants'] ?? [];
        $sizes = $definition['sizes'] ?? [];

        $variant ??= $definition['defaults']['variant'] ?? null;
        $size ??= $definition['defaults']['size'] ?? null;

        if ($variant !== null) {
            $this->assertDeclared($component, 'variant', $variant, $variants);
        }

        if ($size !== null) {
            $this->assertDeclared($component, 'size', $size, $sizes);
        }

        return $this->merger->merge(array_values(array_filter([
            $definition['base'] ?? '',
            $variant !== null ? $variants[$variant] : '',
            $size !== null ? $sizes[$size] : '',
            $this->implodeExtra($extra),
        ])));
    }

    /**
     * @param  array<string, string>  $declared
     */
    private function assertDeclared(string $component, string $property, string $value, array $declared): void
    {
        if (isset($declared[$value])) {
            return;
        }

        throw new InvalidArgumentException(sprintf(
            'UI component [%s] does not support %s [%s]. Allowed %s: %s.',
            $component,
            $property,
            $value,
            $property,
            $declared === [] ? '(none)' : implode(', ', array_keys($declared)),
        ));
    }

    /**
     * @param  array<int|string, string|bool|null>  $extra
     */
    private function implodeExtra(array $extra): string
    {
        $classes = [];

        foreach ($extra as $key => $value) {
            if (is_int($key)) {
                $classes[] = (string) $value;
            } elseif ($value) {
                $classes[] = $key;
            }
        }

        return implode(' ', array_filter($classes));
    }
}
