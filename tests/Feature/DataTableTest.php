<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function dataTableTags(string $html, string $tag): array
{
    preg_match_all('/<'.$tag.'\b[^>]*>/', $html, $matches);

    return $matches[0];
}

function dataTableBasic(): string
{
    return Blade::render(<<<'BLADE'
        <ui:table>
            <ui:table.columns>
                <ui:table.column key="name" sortable sorted direction="asc">Name</ui:table.column>
                <ui:table.column key="email" sortable>Email</ui:table.column>
            </ui:table.columns>
            <ui:table.rows>
                <ui:table.row>
                    <ui:table.cell>Alice</ui:table.cell>
                    <ui:table.cell>alice@example.com</ui:table.cell>
                </ui:table.row>
            </ui:table.rows>
        </ui:table>
        BLADE);
}

it('renders a native table with header cells and body rows without the grid role', function (): void {
    $html = dataTableBasic();

    expect($html)->toContain('<table')
        ->toContain('<thead')
        ->toContain('<tbody')
        ->toContain('<th scope="col"')
        ->toContain('<td')
        ->not->toContain('role="grid"');
});

it('reports ascending, descending and none only on sortable headers', function (): void {
    $ascending = Blade::render('<ui:table.column key="name" sortable sorted direction="asc">Name</ui:table.column>');
    $descending = Blade::render('<ui:table.column key="name" sortable sorted direction="desc">Name</ui:table.column>');
    $none = Blade::render('<ui:table.column key="name" sortable>Name</ui:table.column>');
    $plain = Blade::render('<ui:table.column key="name">Name</ui:table.column>');

    expect($ascending)->toContain('aria-sort="ascending"')
        ->and($descending)->toContain('aria-sort="descending"')
        ->and($none)->toContain('aria-sort="none"')
        ->and($plain)->not->toContain('aria-sort');
});

it('reports an ordering on exactly one header at a time', function (): void {
    $html = dataTableBasic();
    $headers = dataTableTags($html, 'th');

    $ordered = preg_match_all('/aria-sort="(?:ascending|descending)"/', $html);
    $none = preg_match_all('/aria-sort="none"/', $html);

    expect($ordered)->toBe(1)
        ->and($none)->toBe(1)
        ->and($headers[0])->toContain('aria-sort="ascending"')
        ->and($headers[1])->toContain('aria-sort="none"');
});

it('renders a sort button that dispatches the column and the next direction', function (): void {
    $html = Blade::render('<ui:table.column key="name" sortable sorted direction="asc">Name</ui:table.column>');

    expect($html)->toContain('<button type="button"')
        ->toContain('ui-table-sort')
        ->toContain("column: 'name'")
        ->toContain("direction: 'desc'")
        ->toContain('data-column="name"')
        ->toContain('data-direction="desc"');
});

it('expresses the direction toggle per state in the markup', function (): void {
    $ascending = Blade::render('<ui:table.column key="name" sortable sorted direction="asc">Name</ui:table.column>');
    $descending = Blade::render('<ui:table.column key="name" sortable sorted direction="desc">Name</ui:table.column>');
    $unsorted = Blade::render('<ui:table.column key="name" sortable>Name</ui:table.column>');

    expect($ascending)->toContain("direction: 'desc'")
        ->and($descending)->toContain("direction: 'asc'")
        ->and($unsorted)->toContain("direction: 'asc'")
        ->and($unsorted)->toContain('aria-sort="none"');
});

it('starts a different column ascending', function (): void {
    $other = Blade::render('<ui:table.column key="email" sortable sorted direction="asc">Email</ui:table.column>');

    expect($other)->toContain("column: 'email'")
        ->toContain("direction: 'desc'")
        ->and(Blade::render('<ui:table.column key="email" sortable>Email</ui:table.column>'))
        ->toContain('data-direction="asc"');
});

it('applies alignment to the header and the cell', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:table>
            <ui:table.columns>
                <ui:table.column key="name" align="center">Name</ui:table.column>
            </ui:table.columns>
            <ui:table.rows>
                <ui:table.row>
                    <ui:table.cell align="center">Alice</ui:table.cell>
                </ui:table.row>
            </ui:table.rows>
        </ui:table>
        BLADE);

    $headers = dataTableTags($html, 'th');
    $cells = dataTableTags($html, 'td');

    expect($headers[0])->toContain('text-center')
        ->not->toContain('text-left')
        ->and($cells[0])->toContain('text-center');
});

it('adds the sticky class to a sticky column', function (): void {
    $html = Blade::render('<ui:table.column key="name" sticky>Name</ui:table.column>');

    expect($html)->toContain('sticky')
        ->toContain('left-0')
        ->toContain('bg-ui-card');
});

it('adds the sticky class to a sticky cell', function (): void {
    $html = Blade::render('<ui:table.cell sticky>Alice</ui:table.cell>');

    expect($html)->toContain('sticky')
        ->toContain('left-0')
        ->toContain('bg-ui-card');
});

it('leaves a non-sticky cell without the sticky class', function (): void {
    $html = Blade::render('<ui:table.cell>Alice</ui:table.cell>');

    expect($html)->not->toContain('sticky')
        ->not->toContain('left-0');
});

it('renders rows and cells in the given order', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:table>
            <ui:table.columns>
                <ui:table.column>First</ui:table.column>
                <ui:table.column>Second</ui:table.column>
            </ui:table.columns>
            <ui:table.rows>
                <ui:table.row>
                    <ui:table.cell>One</ui:table.cell>
                    <ui:table.cell>Two</ui:table.cell>
                </ui:table.row>
                <ui:table.row>
                    <ui:table.cell colspan="2">Three</ui:table.cell>
                </ui:table.row>
            </ui:table.rows>
        </ui:table>
        BLADE);

    expect(strpos($html, 'One'))->toBeLessThan((int) strpos($html, 'Two'))
        ->and(strpos($html, 'Two'))->toBeLessThan((int) strpos($html, 'Three'))
        ->and($html)->toContain('colspan="2"')
        ->and(substr_count($html, '<tr'))->toBe(3);
});

it('renders nothing for a row without cells', function (): void {
    $empty = Blade::render('<ui:table.row></ui:table.row>');
    $withText = Blade::render('<ui:table.row>Not a cell</ui:table.row>');

    expect(trim($empty))->toBe('')
        ->and(trim($withText))->toBe('');
});

it('keeps the header and renders the empty slot inside the body', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:table>
            <ui:table.columns>
                <ui:table.column>Name</ui:table.column>
                <ui:table.column>Email</ui:table.column>
            </ui:table.columns>
            <ui:table.rows />
            <x-slot:empty>No records</x-slot:empty>
        </ui:table>
        BLADE);

    expect($html)->toContain('<thead')
        ->toContain('Name')
        ->toContain('No records')
        ->toContain('colspan="2"')
        ->and(preg_match('/<tbody\b.*?No records.*?<\/tbody>/s', $html))->toBe(1);
});

it('renders the empty slot when no rows part is provided', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:table>
            <ui:table.columns>
                <ui:table.column>Name</ui:table.column>
            </ui:table.columns>
            <x-slot:empty>Nothing here</x-slot:empty>
        </ui:table>
        BLADE);

    expect($html)->toContain('Nothing here')
        ->and(preg_match('/<tbody\b.*?Nothing here.*?<\/tbody>/s', $html))->toBe(1);
});

it('marks the table busy while loading and keeps existing rows', function (): void {
    $loading = Blade::render(<<<'BLADE'
        <ui:table :loading="true">
            <ui:table.columns>
                <ui:table.column>Name</ui:table.column>
            </ui:table.columns>
            <ui:table.rows>
                <ui:table.row>
                    <ui:table.cell>Alice</ui:table.cell>
                </ui:table.row>
            </ui:table.rows>
        </ui:table>
        BLADE);

    $idle = dataTableBasic();

    expect($loading)->toContain('aria-busy="true"')
        ->toContain('Alice')
        ->and($idle)->not->toContain('aria-busy');
});

it('renders only its rows with no pagination controls', function (): void {
    $html = dataTableBasic();

    expect($html)->toContain('Alice')
        ->not->toContain('pagination')
        ->not->toContain('aria-label="Pagination"')
        ->not->toContain('page=');
});

it('ships no client-side table sorting script', function (): void {
    $files = glob(dirname(__DIR__, 2).'/resources/js/*.js') ?: [];

    expect($files)->not->toBeEmpty();

    foreach ($files as $file) {
        $script = (string) file_get_contents($file);

        expect($script)->not->toContain('ui-table-sort')
            ->not->toContain('table-sort')
            ->not->toContain('sortTable')
            ->not->toContain('tableSort');
    }
});
