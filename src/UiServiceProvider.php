<?php

declare(strict_types=1);

namespace EliCordero\Ui;

use EliCordero\Ui\Console\Commands\AboutCommand;
use EliCordero\Ui\Console\Commands\ComponentsCommand;
use EliCordero\Ui\Console\Commands\InstallCommand;
use EliCordero\Ui\Console\Commands\PublishCommand;
use EliCordero\Ui\Support\ClassMerger;
use EliCordero\Ui\Support\ComponentRegistry;
use EliCordero\Ui\Support\Mergers\ConcatenationMerger;
use EliCordero\Ui\Support\TagPreprocessor;
use EliCordero\Ui\Support\ThemeManager;
use EliCordero\Ui\Support\VariantManager;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class UiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ui.php', 'ui');

        $this->app->singleton(ComponentRegistry::class, function (Application $app): ComponentRegistry {
            $prefix = (string) $app['config']->get('ui.prefix', 'ui');
            $override = $this->app->resourcePath('views/'.$prefix);

            return new ComponentRegistry(
                $prefix,
                [dirname(__DIR__).'/resources/views/components'],
                (array) $app['config']->get('ui.components', []),
                is_dir($override) ? $override : null,
            );
        });

        $this->app->singleton(ClassMerger::class, function (Application $app): ClassMerger {
            $driver = $app['config']->get('ui.merge.driver', 'concat');

            if (is_string($driver) && $driver !== 'concat' && class_exists($driver)) {
                return $app->make($driver);
            }

            return new ConcatenationMerger;
        });

        $this->app->singleton(VariantManager::class, fn (Application $app): VariantManager => new VariantManager(
            (array) $app['config']->get('ui.variants', []),
            $app->make(ClassMerger::class),
        ));

        $this->app->singleton(ThemeManager::class, fn (Application $app): ThemeManager => new ThemeManager(
            (string) $app['config']->get('ui.theme', 'neutral'),
            dirname(__DIR__).'/resources/css/themes',
        ));

        $this->app->singleton(Ui::class, fn (Application $app): Ui => new Ui(
            $app->make(VariantManager::class),
            $app->make(ComponentRegistry::class),
        ));
    }

    public function boot(): void
    {
        $this->loadViewsFrom(dirname(__DIR__).'/resources/views', 'ui');
        $this->loadTranslationsFrom(dirname(__DIR__).'/lang', 'ui');

        $this->app->make(ThemeManager::class)->assertValid();

        $this->bootBlade();

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            dirname(__DIR__).'/config/ui.php' => config_path('ui.php'),
        ], 'ui-config');

        $this->publishes([
            dirname(__DIR__).'/lang' => $this->app->langPath('vendor/ui'),
        ], 'ui-lang');

        $this->publishes([
            dirname(__DIR__).'/resources/js' => public_path('vendor/laravel-ui'),
        ], 'ui-assets');

        $this->commands([
            InstallCommand::class,
            PublishCommand::class,
            ComponentsCommand::class,
            AboutCommand::class,
        ]);
    }

    private function bootBlade(): void
    {
        if ($this->app->bound('ui.blade-registered')) {
            return;
        }

        $this->app->instance('ui.blade-registered', true);

        $registry = $this->app->make(ComponentRegistry::class);

        foreach ([$registry->prefix(), ...$registry->aliases()] as $prefix) {
            foreach ($registry->paths() as $path) {
                Blade::anonymousComponentPath($path, $prefix);
            }
        }

        if ($registry->overridePath() !== null) {
            Blade::anonymousComponentPath($registry->overridePath(), $registry->overridePrefix());
        }

        Blade::prepareStringsForCompilationUsing(
            fn (string $value): string => $this->app->make(TagPreprocessor::class)($value),
        );

        Blade::directive(
            'uiScripts',
            fn (): string => '<?php echo app(\\EliCordero\\Ui\\Ui::class)->scriptsTag(); ?>',
        );
    }
}
