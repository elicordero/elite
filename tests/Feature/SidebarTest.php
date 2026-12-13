<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function sidebarSource(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-sidebar.js');
}

function sidebarView(string $path): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/'.$path);
}

it('renders a sidebar as an aside landmark and never as a dialog', function (): void {
    $html = Blade::render('<ui:sidebar>Content</ui:sidebar>');

    expect($html)
        ->toContain('<aside')
        ->toContain('Content')
        ->not->toContain('role="dialog"')
        ->not->toContain('role="modal"')
        ->not->toContain('aria-modal')
        ->and(substr_count($html, '<aside'))->toBe(1);
});

it('never traps focus or locks page scroll', function (): void {
    $html = Blade::render('<ui:sidebar collapsible>Content</ui:sidebar>');

    expect($html)
        ->not->toContain('aria-modal')
        ->not->toContain('inert')
        ->not->toContain('ui-scroll-locked');

    foreach (['sidebar.blade.php', 'sidebar/header.blade.php', 'sidebar/nav.blade.php', 'sidebar/item.blade.php', 'sidebar/collapse.blade.php'] as $view) {
        expect(sidebarView($view))
            ->not->toContain('x-trap')
            ->not->toContain('inert');
    }

    expect(sidebarSource())
        ->not->toContain('lockScroll')
        ->not->toContain('scroll-locked');
});

it('toggles the collapsed presentation from a labelled control', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:sidebar collapsible>
            <ui:sidebar.collapse />
            <ui:sidebar.nav>
                <ui:sidebar.item href="/dashboard">Dashboard</ui:sidebar.item>
            </ui:sidebar.nav>
        </ui:sidebar>
        BLADE);

    expect($html)
        ->toContain('x-data="uiSidebar(')
        ->toContain('x-bind:class="collapsed ?')
        ->toContain((string) config('ui.variants.sidebar.collapsed'))
        ->toContain('aria-label="Toggle sidebar"')
        ->toContain('x-on:click="toggle()"')
        ->toContain('x-bind:aria-expanded')
        ->and(substr_count($html, 'x-data="uiSidebar'))->toBe(1)
        ->and(sidebarSource())->toContain('toggle: function');
});

it('renders the breakpoint in mobile mode only', function (): void {
    $mobile = Blade::render('<ui:sidebar collapsible="mobile" :breakpoint="768">Content</ui:sidebar>');
    $boolean = Blade::render('<ui:sidebar collapsible>Content</ui:sidebar>');
    $plain = Blade::render('<ui:sidebar>Content</ui:sidebar>');

    expect($mobile)
        ->toContain('data-collapsible="mobile"')
        ->toContain('data-breakpoint="768"')
        ->and($boolean)->toContain('data-collapsible="true"')
        ->and($plain)
        ->not->toContain('data-collapsible')
        ->not->toContain('x-data="uiSidebar');

    expect(sidebarSource())
        ->toContain('matchMedia')
        ->toContain('breakpoint - 1')
        ->toContain("mode !== 'mobile'");
});

it('marks exactly the current item with aria-current page', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:sidebar.nav>
            <ui:sidebar.item href="/dashboard" active>Dashboard</ui:sidebar.item>
            <ui:sidebar.item href="/reports">Reports</ui:sidebar.item>
        </ui:sidebar.nav>
        BLADE);

    preg_match_all('/<a\b[^>]*>/', $html, $anchors);

    expect($anchors[0])->toHaveCount(2)
        ->and($anchors[0][0])->toContain('aria-current="page"')
        ->and($anchors[0][1])->not->toContain('aria-current')
        ->and(substr_count($html, 'aria-current'))->toBe(1);
});

it('renders destination items as anchors and plain items without a link', function (): void {
    $link = Blade::render('<ui:sidebar.item href="/dashboard">Dashboard</ui:sidebar.item>');
    $plain = Blade::render('<ui:sidebar.item>Overview</ui:sidebar.item>');

    expect($link)
        ->toMatch('/<a\b[^>]*href="\/dashboard"[^>]*>/')
        ->toContain('Dashboard')
        ->and($plain)
        ->not->toContain('href=')
        ->not->toContain('<a')
        ->toContain('Overview');
});

it('never persists the collapsed state and owns no document listener', function (): void {
    $source = sidebarSource();

    expect($source)
        ->not->toContain('cookie')
        ->not->toContain('localStorage')
        ->not->toContain('sessionStorage')
        ->not->toContain('document.addEventListener')
        ->toContain("window.Ui.register('uiSidebar'")
        ->toContain('if (!window.Ui)')
        ->not->toContain('Alpine.start')
        ->not->toContain('import ')
        ->and(substr_count($source, "window.Ui.register('uiSidebar'"))->toBe(1);
});

it('keeps the sidebar in view when sticky is set', function (): void {
    $sticky = Blade::render('<ui:sidebar sticky>Content</ui:sidebar>');
    $plain = Blade::render('<ui:sidebar>Content</ui:sidebar>');

    expect($sticky)
        ->toContain('sticky')
        ->toContain('top-0')
        ->and($plain)->not->toContain('sticky');
});

it('renders navigation and groups as lists with a label', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:sidebar>
            <ui:sidebar.nav label="Main">
                <ui:sidebar.item href="/dashboard">Dashboard</ui:sidebar.item>
                <ui:sidebar.group label="Workspace">
                    <ui:sidebar.item href="/projects">Projects</ui:sidebar.item>
                </ui:sidebar.group>
            </ui:sidebar.nav>
        </ui:sidebar>
        BLADE);

    expect($html)
        ->toContain('<nav')
        ->toContain('aria-label="Main"')
        ->toContain('Workspace')
        ->and(substr_count($html, '<ul'))->toBe(2)
        ->and(substr_count($html, '<li'))->toBe(3);
});
