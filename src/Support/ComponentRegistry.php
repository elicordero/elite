<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support;

use FilesystemIterator;
use InvalidArgumentException;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

final class ComponentRegistry
{
    /**
     * @param  list<string>  $paths
     * @param  array{only?: list<string>|null, except?: list<string>}  $filter
     */
    public function __construct(
        private readonly string $prefix,
        private readonly array $paths,
        private readonly array $filter = ['only' => null, 'except' => []],
        private readonly ?string $overridePath = null,
    ) {}

    public function prefix(): string
    {
        return $this->prefix;
    }

    /**
     * Additional prefixes that keep resolving. `ui` is the historical name and
     * stays an alias so packaged components can reference each other and older
     * templates keep compiling after the public prefix changes.
     *
     * @return list<string>
     */
    public function aliases(): array
    {
        return $this->prefix === 'ui' ? [] : ['ui'];
    }

    /**
     * Prefix used to register the application override directory. It is a
     * different prefix on purpose: two anonymous component paths sharing one
     * prefix resolve differently in Laravel 12 and 13.
     */
    public function overridePrefix(): string
    {
        return $this->prefix.'app';
    }

    public function overridePath(): ?string
    {
        return $this->overridePath;
    }

    /**
     * @return list<string>
     */
    public function paths(): array
    {
        return $this->paths;
    }

    /**
     * Whether the application ships its own view for this component.
     */
    public function hasOverride(string $name): bool
    {
        if ($this->overridePath === null) {
            return false;
        }

        return is_file($this->overridePath.'/'.str_replace('.', '/', $name).'.blade.php');
    }

    /**
     * Every component view, named with dots for nested directories.
     *
     * @return list<string>
     */
    public function names(): array
    {
        $names = [];

        foreach ($this->scannedPaths() as $path) {
            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
            );

            foreach ($iterator as $file) {
                if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($path) + 1));
                $names[] = str_replace('/', '.', substr($relative, 0, -strlen('.blade.php')));
            }
        }

        $names = array_values(array_unique($names));
        sort($names);

        return $names;
    }

    /**
     * @return list<string>
     */
    private function scannedPaths(): array
    {
        $paths = [];

        foreach ($this->paths as $path) {
            if (is_dir($path)) {
                $paths[] = $path;
            }
        }

        if ($this->overridePath !== null && is_dir($this->overridePath)) {
            $paths[] = $this->overridePath;
        }

        return $paths;
    }

    public function has(string $name): bool
    {
        return in_array($name, $this->names(), true);
    }

    public function enabled(string $name): bool
    {
        $only = $this->filter['only'] ?? null;
        $except = $this->filter['except'] ?? [];

        if (is_array($only) && $only !== [] && ! in_array($name, $only, true)) {
            return false;
        }

        return ! in_array($name, $except, true);
    }

    public function assertEnabled(string $name): void
    {
        if ($this->enabled($name)) {
            return;
        }

        throw new InvalidArgumentException(sprintf(
            'UI component [%s] is disabled by the ui.components.only / ui.components.except configuration.',
            $name,
        ));
    }

    /**
     * @return array<string, array{name: string, category: string|null, enabled: bool}>
     */
    public function all(): array
    {
        $components = [];

        foreach ($this->names() as $name) {
            $components[$name] = [
                'name' => $name,
                'category' => str_contains($name, '.') ? null : $name,
                'enabled' => $this->enabled($name),
            ];
        }

        return $components;
    }
}
