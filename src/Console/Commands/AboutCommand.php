<?php

declare(strict_types=1);

namespace EliCordero\Ui\Console\Commands;

use Composer\InstalledVersions;
use EliCordero\Ui\Support\ComponentRegistry;
use EliCordero\Ui\Support\ThemeManager;
use Illuminate\Console\Command;

class AboutCommand extends Command
{
    protected $signature = 'ui:about';

    protected $description = 'Report package version and effective configuration';

    public function handle(): int
    {
        $registry = $this->laravel->make(ComponentRegistry::class);

        $this->components->info('Laravel UI');
        $this->components->twoColumnDetail('Package', 'elicordero/elite');
        $this->components->twoColumnDetail('Version', $this->packageVersion());
        $this->components->twoColumnDetail('Prefix', $registry->prefix());
        $this->components->twoColumnDetail('Theme', $this->laravel->make(ThemeManager::class)->current());
        $this->components->twoColumnDetail('Dark mode', (string) config('ui.dark_mode', 'class'));
        $this->components->twoColumnDetail('Merge driver', (string) config('ui.merge.driver', 'concat'));
        $this->components->twoColumnDetail('Components', (string) count($registry->all()));

        return self::SUCCESS;
    }

    private function packageVersion(): string
    {
        if (class_exists(InstalledVersions::class) && InstalledVersions::isInstalled('elicordero/elite')) {
            return InstalledVersions::getPrettyVersion('elicordero/elite') ?? 'dev';
        }

        return 'dev';
    }
}
