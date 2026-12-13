<?php

declare(strict_types=1);

// The workbench view namespace is registered by Testbench's Workbench service
// only for the `serve` command; the package TestCase does not boot it. Mirror
// that wiring here and load the real route file so the HTTP test exercises the
// same view the workbench serves.
beforeEach(function (): void {
    $this->app['view']->addNamespace(
        'workbench',
        dirname(__DIR__, 2).'/workbench/resources/views',
    );

    require dirname(__DIR__, 2).'/workbench/routes/web.php';
});

it('serves the showcase from the root route', function (): void {
    $this->get('/')->assertOk();
});

it('renders a landmark for every component family', function (): void {
    $response = $this->get('/');

    $response->assertOk()
        // Overlays: native dialog, dropdown/context-menu panel, tab list.
        ->assertSee('<dialog', false)
        ->assertSee('role="menu"', false)
        ->assertSee('role="tablist"', false)
        // Advanced: data table, server-rendered SVG chart, sidebar region.
        ->assertSee('<table', false)
        ->assertSee('role="img"', false)
        ->assertSee('<aside', false)
        // Actions and forms still carry their real markup.
        ->assertSee('Save changes')
        ->assertSee('<select', false)
        ->assertSee('role="switch"', false)
        ->assertSee('role="tooltip"', false);
});
