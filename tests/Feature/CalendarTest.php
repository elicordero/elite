<?php

declare(strict_types=1);

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Str;

function calendarXPath(string $html): DOMXPath
{
    libxml_use_internal_errors(true);

    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html);

    libxml_clear_errors();

    return new DOMXPath($document);
}

/**
 * @return list<array{date: string, text: string, selected: string, disabled: string, tabindex: string, class: string}>
 */
function calendarDays(string $html): array
{
    $days = [];

    foreach (calendarXPath($html)->query('//button[@data-date]') as $node) {
        $days[] = [
            'date' => $node->getAttribute('data-date'),
            'text' => trim($node->textContent),
            'selected' => $node->getAttribute('aria-selected'),
            'disabled' => $node->getAttribute('aria-disabled'),
            'tabindex' => $node->getAttribute('tabindex'),
            'class' => $node->getAttribute('class'),
        ];
    }

    return $days;
}

/**
 * @param  list<array{date: string}>  $days
 * @return array{date: string, text: string, selected: string, disabled: string, tabindex: string, class: string}
 */
function calendarDay(array $days, string $date): array
{
    foreach ($days as $day) {
        if ($day['date'] === $date) {
            return $day;
        }
    }

    return [
        'date' => '', 'text' => '', 'selected' => '', 'disabled' => '',
        'tabindex' => '', 'class' => '',
    ];
}

/**
 * @return list<string>
 */
function calendarWeekdays(string $html): array
{
    $labels = [];

    foreach (calendarXPath($html)->query('//thead//th[@scope="col"]') as $node) {
        $labels[] = trim($node->textContent);
    }

    return $labels;
}

function calendarTitle(string $html): string
{
    $node = calendarXPath($html)->query('//*[@aria-live="polite"]')->item(0);

    return trim($node?->textContent ?? '');
}

function calendarRuntime(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-calendar.js');
}

it('renders a complete month grid on the server', function (): void {
    $html = Blade::render('<ui:calendar value="2026-07-15" />');
    $xpath = calendarXPath($html);

    expect($xpath->query('//table')->length)->toBe(1)
        ->and($xpath->query('//thead//th[@scope="col"]')->length)->toBe(7)
        ->and($xpath->query('//thead//tr')->length)->toBe(1)
        ->and($xpath->query('//tbody/tr')->length)->toBe(5)
        ->and(calendarDays($html))->toHaveCount(31)
        ->and(calendarDays($html)[0]['date'])->toBe('2026-07-01')
        ->and(calendarDays($html)[30]['date'])->toBe('2026-07-31')
        ->and(calendarTitle($html))->toContain('July')
        ->and($html)->not->toContain('role="grid"')
        ->and($html)->not->toContain('role="table"');
});

it('starts the week on Monday by default', function (): void {
    $html = Blade::render('<ui:calendar value="2026-07-15" />');
    $weekdays = calendarWeekdays($html);

    // 2026-07-01 is a Wednesday, so Monday start pads three cells before it.
    expect($weekdays[0])->toBe('Mon')
        ->and($weekdays[6])->toBe('Sun')
        ->and(array_slice(array_column(calendarDays($html), 'date'), 0, 4))
        ->toBe(['2026-07-01', '2026-07-02', '2026-07-03', '2026-07-04']);
});

it('moves the first column to Sunday when start-day is Sunday', function (): void {
    $html = Blade::render('<ui:calendar value="2026-07-15" start-day="7" />');
    $weekdays = calendarWeekdays($html);

    // Wednesday is the fourth column when Sunday leads, so three days fit in
    // the first week.
    expect($weekdays[0])->toBe('Sun')
        ->and($weekdays[6])->toBe('Sat')
        ->and(array_slice(array_column(calendarDays($html), 'date'), 0, 4))
        ->toBe(['2026-07-01', '2026-07-02', '2026-07-03', '2026-07-04']);
});

it('renders month and weekday names in the requested locale', function (): void {
    app()->setLocale('es');

    $spanish = Blade::render('<ui:calendar value="2026-07-15" month="2026-07" />');
    $english = Blade::render('<ui:calendar value="2026-07-15" month="2026-07" locale="en" />');

    expect(Str::lower(calendarTitle($spanish)))->toContain('julio')
        ->and(Str::lower(calendarWeekdays($spanish)[0]))->toContain('lun')
        ->and(calendarTitle($english))->toContain('July')
        ->and(calendarWeekdays($english)[0])->toBe('Mon');
});

it('changes the rendered month and year when another month is requested', function (): void {
    $december = Blade::render('<ui:calendar value="2026-12-10" month="2026-12" />');
    $january = Blade::render('<ui:calendar value="2027-01-10" month="2027-01" />');

    expect(calendarTitle($december))->toContain('December')
        ->toContain('2026')
        ->and(calendarTitle($january))->toContain('January')
        ->toContain('2027')
        ->and($december)->toContain('data-calendar-nav="prev"')
        ->toContain('data-calendar-nav="next"')
        ->and($january)->toContain('data-month="2027-01"');
});

it('marks days before the minimum and after the maximum unavailable', function (): void {
    $minimum = Blade::render('<ui:calendar value="2026-07-15" month="2026-07" min="2026-07-10" />');
    $maximum = Blade::render('<ui:calendar value="2026-07-15" month="2026-07" max="2026-07-20" />');

    expect(calendarDay(calendarDays($minimum), '2026-07-09')['disabled'])->toBe('true')
        ->and(calendarDay(calendarDays($minimum), '2026-07-10')['disabled'])->toBe('')
        ->and(calendarDay(calendarDays($maximum), '2026-07-21')['disabled'])->toBe('true')
        ->and(calendarDay(calendarDays($maximum), '2026-07-20')['disabled'])->toBe('');
});

it('marks an explicitly unavailable day', function (): void {
    $html = Blade::render(<<<'BLADE'
        <ui:calendar value="2026-07-15" month="2026-07" :unavailable="['2026-07-04']" />
        BLADE);

    $day = calendarDay(calendarDays($html), '2026-07-04');

    expect($day['disabled'])->toBe('true')
        ->and($day['class'])->toContain('opacity-50')
        ->and(calendarRuntime())->toContain('aria-disabled')
        ->toContain('available(day)');
});

it('renders the selected value as a date-only string', function (): void {
    $html = Blade::render('<ui:calendar value="2026-07-15" month="2026-07" />');
    $selected = array_values(array_filter(
        calendarDays($html),
        fn (array $day): bool => $day['selected'] === 'true',
    ));

    expect($selected)->toHaveCount(1)
        ->and($selected[0]['date'])->toBe('2026-07-15')
        ->and($selected[0]['text'])->toBe('15')
        ->and($selected[0]['class'])->toContain('bg-ui-primary')
        ->and($selected[0]['date'])->not->toContain('00:');
});

it('marks today only when with-today is enabled', function (): void {
    $today = Carbon::today();

    $marked = Blade::render('<ui:calendar value="'.$today->toDateString().'" month="'.$today->format('Y-m').'" with-today />');
    $plain = Blade::render('<ui:calendar value="'.$today->toDateString().'" month="'.$today->format('Y-m').'" />');

    $ringed = array_values(array_filter(
        calendarDays($marked),
        fn (array $day): bool => str_contains($day['class'], 'ring-1'),
    ));

    expect($ringed)->toHaveCount(1)
        ->and($ringed[0]['date'])->toBe($today->toDateString())
        ->and($plain)->not->toContain('ring-1 ring-ui-ring');
});

it('leaves a single tab stop on the focused day', function (): void {
    // The value is in another month, so the first selectable day is focused.
    $html = Blade::render('<ui:calendar value="2026-07-15" month="2026-08" />');
    $days = calendarDays($html);
    $stops = array_values(array_filter($days, fn (array $day): bool => $day['tabindex'] === '0'));

    expect($stops)->toHaveCount(1)
        ->and($stops[0]['date'])->toBe('2026-08-01')
        ->and(array_values(array_unique(array_column($days, 'tabindex'))))->toEqualCanonicalizing(['-1', '0']);
});

it('ships a dependency-free runtime that registers uiCalendar once', function (): void {
    $script = calendarRuntime();

    expect($script)->toContain("window.Ui.register('uiCalendar'")
        ->toContain('if (!window.Ui)')
        ->not->toContain('import ')
        ->not->toContain('Alpine.start')
        ->not->toContain('alpinejs')
        ->and(substr_count($script, 'Ui.register('))->toBe(1);
});

it('implements the keyboard and selection contract in the runtime', function (): void {
    $script = calendarRuntime();

    foreach (['ArrowRight', 'ArrowLeft', 'ArrowUp', 'ArrowDown', 'Home', 'End', 'PageUp', 'PageDown', 'preventDefault', 'focus()'] as $token) {
        expect($script)->toContain($token);
    }

    expect($script)->toContain("this.\$dispatch('ui-calendar-select'")
        ->toContain("this.\$dispatch('ui-calendar-month'");
});

it('keeps an English fallback for builds without the intl extension', function (): void {
    $view = (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/calendar.blade.php');

    expect($view)->toContain('class_exists(\IntlDateFormatter::class)')
        ->toContain("'January'")
        ->toContain("'Mon'")
        ->toContain("'December'");
});
