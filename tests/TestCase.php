<?php

declare(strict_types=1);

namespace EliCordero\Ui\Tests;

use BladeUI\Icons\BladeIconsServiceProvider;
use EliCordero\Ui\Support\ComponentRegistry;
use EliCordero\Ui\Ui;
use EliCordero\Ui\UiServiceProvider;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use MallardDuck\LucideIcons\BladeLucideIconsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
    }

    /**
     * Anonymous component views compile to a name derived from the prefix, so a
     * compiled view can outlive a changed prefix or override path.
     */
    private static bool $compiledViewsCleared = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (! self::$compiledViewsCleared) {
            Artisan::call('view:clear');
            self::$compiledViewsCleared = true;
        }
    }

    protected function getPackageProviders($app): array
    {
        return [
            BladeIconsServiceProvider::class,
            BladeLucideIconsServiceProvider::class,
            UiServiceProvider::class,
        ];
    }

    /**
     * Register a fixture component directory as the application override path
     * and include it in the component registry.
     */
    protected function withFixtures(string $directory): static
    {
        $prefix = (string) config('ui.prefix', 'ui');

        $registry = new ComponentRegistry(
            $prefix,
            [dirname(__DIR__).'/resources/views/components'],
            (array) config('ui.components', ['only' => null, 'except' => []]),
            $directory,
        );

        Blade::anonymousComponentPath($directory, $registry->overridePrefix());

        $this->app->instance(ComponentRegistry::class, $registry);
        $this->app->forgetInstance(Ui::class);

        return $this;
    }
}
