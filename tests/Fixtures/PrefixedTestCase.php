<?php

declare(strict_types=1);

namespace EliCordero\Ui\Tests\Fixtures;

use EliCordero\Ui\Tests\TestCase;

abstract class PrefixedTestCase extends TestCase
{
    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('ui.prefix', 'foo');
    }
}
