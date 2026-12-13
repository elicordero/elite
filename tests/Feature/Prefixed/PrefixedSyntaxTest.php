<?php

declare(strict_types=1);

namespace EliCordero\Ui\Tests\Feature\Prefixed;

use EliCordero\Ui\Tests\Fixtures\PrefixedTestCase;
use Illuminate\Support\Facades\Blade;

final class PrefixedSyntaxTest extends PrefixedTestCase
{
    private function registerFixtures(): void
    {
        $this->withFixtures(dirname(__DIR__, 2).'/Fixtures/views/components');
    }

    public function test_custom_prefix_resolves_the_component(): void
    {
        $this->registerFixtures();

        expect(Blade::render('<foo:probe>prefixed-body</foo:probe>'))
            ->toContain('>prefixed-body</div>');
    }

    public function test_the_ui_prefix_stays_available_as_an_alias(): void
    {
        $this->registerFixtures();

        expect(Blade::render('<ui:probe>aliased-body</ui:probe>'))
            ->toContain('>aliased-body</div>');
    }

    public function test_a_foreign_prefix_is_not_compiled(): void
    {
        $this->registerFixtures();

        expect(Blade::render('<zz:probe>foreign</zz:probe>'))
            ->toBe('<zz:probe>foreign</zz:probe>');
    }
}
