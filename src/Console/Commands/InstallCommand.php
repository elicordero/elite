<?php

declare(strict_types=1);

namespace EliCordero\Ui\Console\Commands;

use Composer\InstalledVersions;
use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'ui:install {--publish : Publish the configuration file}';

    protected $description = 'Check the environment and report the required UI integration steps';

    public function handle(): int
    {
        $this->components->info('Laravel UI installation check');

        $this->components->twoColumnDetail('PHP', PHP_VERSION);
        $this->components->twoColumnDetail('Laravel', $this->laravel->version());
        $this->components->twoColumnDetail('Livewire', $this->livewireState());
        $this->components->twoColumnDetail('Tailwind stylesheet', $this->hasTailwindStylesheet() ? 'detected' : 'not detected');

        $this->newLine();
        $this->components->info('Add these lines to your Tailwind stylesheet:');
        $this->line('@import "tailwindcss";');
        $this->line('@import "../../vendor/elicordero/laravel-ui/resources/css/ui.css";');
        $this->line('@source "../../vendor/elicordero/laravel-ui/resources/views";');
        $this->line('@source "../../vendor/elicordero/laravel-ui/config/ui.php";');

        if ($this->option('publish')) {
            $this->newLine();
            $this->components->info('Publishing configuration...');
            $this->call('vendor:publish', ['--tag' => 'ui-config']);
        }

        return self::SUCCESS;
    }

    private function livewireState(): string
    {
        if (! class_exists(InstalledVersions::class) || ! InstalledVersions::isInstalled('livewire/livewire')) {
            return 'not installed';
        }

        return 'installed ('.(InstalledVersions::getPrettyVersion('livewire/livewire') ?? 'unknown').')';
    }

    private function hasTailwindStylesheet(): bool
    {
        foreach (glob(base_path('resources/css/*.css')) ?: [] as $file) {
            if (str_contains((string) file_get_contents($file), '@import "tailwindcss"')) {
                return true;
            }
        }

        return false;
    }
}
