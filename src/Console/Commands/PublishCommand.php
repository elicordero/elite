<?php

declare(strict_types=1);

namespace EliCordero\Ui\Console\Commands;

use Illuminate\Console\Command;

class PublishCommand extends Command
{
    protected $signature = 'ui:publish {--tag= : Publish a single group}';

    protected $description = 'Publish UI package resources';

    public function handle(): int
    {
        $tag = $this->option('tag');

        $tags = is_string($tag) && $tag !== ''
            ? [$tag]
            : ['ui-config', 'ui-lang', 'ui-assets'];

        foreach ($tags as $group) {
            $this->components->info("Publishing [{$group}]");
            $this->call('vendor:publish', ['--tag' => $group]);
        }

        return self::SUCCESS;
    }
}
