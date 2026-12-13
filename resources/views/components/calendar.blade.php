@props([
    'value' => null,
    'month' => null,
    'min' => null,
    'max' => null,
    'unavailable' => [],
    'startDay' => 1,
    'locale' => null,
    'withToday' => false,
    'navigation' => true,
    'name' => null,
])

@php
    $toDate = function ($date) {
        if ($date === null || $date === '') {
            return null;
        }

        return $date instanceof \DateTimeInterface
            ? $date->format('Y-m-d')
            : \Illuminate\Support\Carbon::parse($date)->toDateString();
    };

    // Date-only strings: no time component and no timezone conversion.
    $value = $toDate($value) ?? \Illuminate\Support\Carbon::today()->toDateString();
    $selected = \Illuminate\Support\Carbon::parse($value)->startOfDay();

    $monthStart = \Illuminate\Support\Carbon::parse($month !== null && $month !== '' ? $month.'-01' : $selected->format('Y-m').'-01')->startOfMonth();
    $month = $monthStart->format('Y-m');

    // 1 (Monday) through 7 (Sunday), ISO order.
    $startDay = (int) $startDay;
    $startDay = $startDay >= 1 && $startDay <= 7 ? $startDay : 1;

    $minDate = $toDate($min);
    $maxDate = $toDate($max);

    $unavailableDates = array_map(
        fn ($date) => $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : (string) $date,
        (array) $unavailable,
    );

    $today = \Illuminate\Support\Carbon::today()->toDateString();

    $isDisabled = function (string $date) use ($minDate, $maxDate, $unavailableDates): bool {
        return ($minDate !== null && $date < $minDate)
            || ($maxDate !== null && $date > $maxDate)
            || in_array($date, $unavailableDates, true);
    };

    $leading = ($monthStart->dayOfWeekIso - $startDay + 7) % 7;
    $daysInMonth = $monthStart->daysInMonth;

    $cells = array_fill(0, $leading, null);

    for ($day = 1; $day <= $daysInMonth; $day++) {
        $cells[] = $day;
    }

    while (count($cells) % 7 !== 0) {
        $cells[] = null;
    }

    $weeks = array_chunk($cells, 7);

    // The single tab stop: the selected day when it is in this month, otherwise
    // the first selectable day.
    $focusDate = null;

    if ($selected->format('Y-m') === $month) {
        $focusDate = $value;
    } else {
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $candidate = $monthStart->copy()->day($day)->toDateString();

            if (! $isDisabled($candidate)) {
                $focusDate = $candidate;

                break;
            }
        }
    }

    $locale = $locale !== null && $locale !== '' ? (string) $locale : app()->getLocale();

    $fallbackMonths = [
        1 => 'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
    ];

    $fallbackWeekdays = [1 => 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    $monthName = $fallbackMonths[(int) $monthStart->month];
    $weekdayLabels = $fallbackWeekdays;

    // IntlDateFormatter is preferred; the arrays above keep the grid valid
    // without the intl extension.
    if (class_exists(\IntlDateFormatter::class)) {
        $utc = new \DateTimeZone('UTC');
        $monthFormatter = new \IntlDateFormatter($locale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, $utc, \IntlDateFormatter::GREGORIAN, 'LLLL');
        $weekdayFormatter = new \IntlDateFormatter($locale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, $utc, \IntlDateFormatter::GREGORIAN, 'EEE');

        $monthName = (string) $monthFormatter->format(new \DateTimeImmutable($monthStart->toDateString(), $utc));

        $weekdayReference = new \DateTimeImmutable('2024-01-01', $utc);

        foreach (array_keys($fallbackWeekdays) as $iso) {
            $weekdayLabels[$iso] = (string) $weekdayFormatter->format($weekdayReference->modify('+'.($iso - 1).' days'));
        }
    }

    // Columns start at start-day, not Monday, so the header matches the padding.
    $weekdayColumns = [];

    for ($offset = 0; $offset < 7; $offset++) {
        $iso = (($startDay - 1 + $offset) % 7) + 1;
        $weekdayColumns[$iso] = $weekdayLabels[$iso];
    }

    $title = trim($monthName.' '.$monthStart->year);

    $caller = $attributes->get('class');
    $base = (string) config('ui.variants.calendar.base', '');

    $rootClasses = trim(implode(' ', array_filter([
        $base,
        is_string($caller) ? $caller : '',
    ], fn ($class) => $class !== '')));

    $config = [
        'month' => $month,
        'startDay' => $startDay,
    ];
@endphp

<div
    x-data="uiCalendar({{ \Illuminate\Support\Js::from($config) }})"
    x-on:keydown="onKeydown($event)"
    x-on:click="onClick($event)"
    data-month="{{ $month }}"
    data-start-day="{{ $startDay }}"
    {{ $attributes->except('class')->class($rootClasses) }}
>
    @if ($name !== null)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endif

    <div class="{{ config('ui.variants.calendar.header', '') }}">
        @if ($navigation)
            <button type="button" data-calendar-nav="prev" aria-label="Previous month" class="{{ config('ui.variants.calendar.nav', '') }}" x-on:click="previousMonth()">&lsaquo;</button>
        @else
            <span></span>
        @endif

        <div aria-live="polite">{{ $title }}</div>

        @if ($navigation)
            <button type="button" data-calendar-nav="next" aria-label="Next month" class="{{ config('ui.variants.calendar.nav', '') }}" x-on:click="nextMonth()">&rsaquo;</button>
        @else
            <span></span>
        @endif
    </div>

    <table class="{{ config('ui.variants.calendar.grid', '') }}">
        <thead>
            <tr>
                @foreach ($weekdayColumns as $iso => $label)
                    <th scope="col" class="{{ config('ui.variants.calendar.weekday', '') }}">{{ $label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($weeks as $week)
                <tr>
                    @foreach ($week as $day)
                        @if ($day === null)
                            <td class="{{ config('ui.variants.calendar.outside', '') }}" aria-hidden="true"></td>
                        @else
                            @php
                                $date = $monthStart->copy()->day($day)->toDateString();
                            @endphp

                            <ui:calendar.day
                                :date="$date"
                                :day="$day"
                                :selected="$date === $value"
                                :today="(bool) $withToday && $date === $today"
                                :disabled="$isDisabled($date)"
                                :focused="$date === $focusDate"
                            />
                        @endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
