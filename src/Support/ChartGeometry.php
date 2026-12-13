<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support;

/**
 * Maps a series of numeric values onto a fixed viewBox.
 *
 * One domain serves every mark and the y axis. `baseline` picks it:
 * `zero` spans 0..max for non-negative series (min..max with negatives, so
 * bars straddle the zero line); `min` always spans min..max (a zoomed line).
 *
 * Pure arithmetic: no Laravel, no I/O, so the chart marks stay unit-testable.
 */
final class ChartGeometry
{
    /** @var list<float> */
    private array $values;

    private float $min;

    private float $max;

    private float $domainMin;

    private float $domainMax;

    /**
     * @param  array<array-key, int|float|string>  $values
     */
    public function __construct(
        array $values,
        private readonly int $width = 320,
        private readonly int $height = 160,
        private readonly int $padding = 8,
        private readonly string $baseline = 'zero',
    ) {
        $this->values = array_values(array_map(static fn (int|float|string $value): float => (float) $value, $values));
        $this->min = $this->values === [] ? 0.0 : min($this->values);
        $this->max = $this->values === [] ? 0.0 : max($this->values);

        $this->domainMax = $this->max;
        $this->domainMin = $baseline !== 'min' && $this->values !== [] && $this->min >= 0 ? 0.0 : $this->min;
    }

    /**
     * One [x, y] pair per value, evenly spaced in x and inverted in y.
     *
     * @return list<array{float, float}>
     */
    public function points(): array
    {
        if ($this->values === []) {
            return [];
        }

        $count = count($this->values);

        if ($count === 1) {
            return [[(float) ($this->width / 2), $this->yFor($this->values[0])]];
        }

        $left = (float) $this->padding;
        $step = ($this->width - 2 * $this->padding) / ($count - 1);

        $points = [];

        foreach ($this->values as $index => $value) {
            $points[] = [$left + $index * $step, $this->yFor($value)];
        }

        return $points;
    }

    public function path(): string
    {
        $points = $this->points();

        if ($points === []) {
            return '';
        }

        $segments = array_map(
            fn (array $point): string => $this->number($point[0]).' '.$this->number($point[1]),
            $points,
        );

        return 'M '.implode(' L ', $segments);
    }

    /**
     * One [x, y, width, height] rectangle per value.
     *
     * The shared domain sets the scale; bars grow from the zero line, clamped
     * to the plot, so a `min` baseline zooms and negatives draw both ways.
     *
     * @return list<array{float, float, float, float}>
     */
    public function bars(float $gapRatio = 0.2): array
    {
        $count = count($this->values);

        if ($count === 0) {
            return [];
        }

        $left = (float) $this->padding;
        $top = (float) $this->padding;
        $bottom = (float) ($this->height - $this->padding);
        $slot = ($this->width - 2 * $this->padding) / $count;
        $barWidth = $slot * (1 - $gapRatio);
        $offset = ($slot - $barWidth) / 2;

        $baseline = min($bottom, max($top, $this->yFor(0.0)));

        $bars = [];

        foreach ($this->values as $index => $value) {
            $y = $this->yFor($value);

            $bars[] = [$left + $index * $slot + $offset, min($y, $baseline), $barWidth, abs($baseline - $y)];
        }

        return $bars;
    }

    /**
     * Evenly spaced y-axis values across the shared domain, inclusive.
     *
     * @return list<float>
     */
    public function ticks(int $count = 4): array
    {
        if ($this->values === []) {
            return [];
        }

        if ($count < 2) {
            return [$this->domainMin];
        }

        $step = ($this->domainMax - $this->domainMin) / ($count - 1);

        $ticks = [];

        for ($index = 0; $index < $count; $index++) {
            $ticks[] = $this->domainMin + $index * $step;
        }

        return $ticks;
    }

    public function empty(): bool
    {
        return $this->values === [];
    }

    /**
     * The y coordinate a value maps to in the shared domain; mid-height when
     * the domain is flat.
     */
    public function yFor(float $value): float
    {
        if ($this->values === [] || $this->domainMax === $this->domainMin) {
            return $this->height / 2;
        }

        $top = (float) $this->padding;
        $bottom = (float) ($this->height - $this->padding);
        $ratio = ($value - $this->domainMin) / ($this->domainMax - $this->domainMin);

        return $bottom - $ratio * ($bottom - $top);
    }

    private function number(float $value): string
    {
        $formatted = rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');

        return $formatted === '-0' ? '0' : $formatted;
    }
}
