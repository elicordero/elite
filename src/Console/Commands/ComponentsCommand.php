<?php

declare(strict_types=1);

namespace EliCordero\Ui\Console\Commands;

use EliCordero\Ui\Support\ComponentRegistry;
use Illuminate\Console\Command;

class ComponentsCommand extends Command
{
    protected $signature = 'ui:components';

    protected $description = 'List the registered UI components';

    public function handle(): int
    {
        $components = array_values($this->laravel->make(ComponentRegistry::class)->all());

        if ($components === []) {
            $this->components->info('No components registered.');

            return self::SUCCESS;
        }

        $this->table(
            ['Name', 'Category', 'Status'],
            array_map(fn (array $component): array => [
                $component['name'],
                $component['category'] ?? '-',
                $component['enabled'] ? 'enabled' : 'disabled',
            ], $components),
        );

        return self::SUCCESS;
    }
}
