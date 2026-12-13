<?php

declare(strict_types=1);

use EliCordero\Ui\Support\ChartGeometry;

it('centres a single value on both axes under a min baseline', function (): void {
    $geometry = new ChartGeometry([5], 120, 60, 10, 'min');

    expect($geometry->points())->toBe([[60.0, 30.0]])
        ->and($geometry->path())->toBe('M 60 30')
        ->and($geometry->empty())->toBeFalse();
});

it('draws a flat line at mid height for all-equal values under a min baseline', function (): void {
    $geometry = new ChartGeometry([5, 5, 5], 120, 60, 10, 'min');

    expect($geometry->points())->toBe([[10.0, 30.0], [60.0, 30.0], [110.0, 30.0]])
        ->and($geometry->path())->toBe('M 10 30 L 60 30 L 110 30');
});

it('spaces points evenly and inverts the y axis under a min baseline', function (): void {
    $geometry = new ChartGeometry([1, 3], 120, 60, 10, 'min');

    expect($geometry->points())->toBe([[10.0, 50.0], [110.0, 10.0]])
        ->and($geometry->path())->toBe('M 10 50 L 110 10');
});

it('scales negative values against the same min and max range', function (): void {
    $geometry = new ChartGeometry([-10, 0, 10], 120, 60, 10);

    expect($geometry->points())->toBe([[10.0, 50.0], [60.0, 30.0], [110.0, 10.0]])
        ->and($geometry->path())->toBe('M 10 50 L 60 30 L 110 10');
});

it('casts numeric strings to floats', function (): void {
    $geometry = new ChartGeometry(['1', '3'], 120, 60, 10, 'min');

    expect($geometry->points())->toBe([[10.0, 50.0], [110.0, 10.0]]);
});

it('returns empty geometry for an empty series', function (): void {
    $geometry = new ChartGeometry([]);

    expect($geometry->points())->toBe([])
        ->and($geometry->path())->toBe('')
        ->and($geometry->bars())->toBe([])
        ->and($geometry->ticks())->toBe([])
        ->and($geometry->empty())->toBeTrue();
});

it('draws one rectangle per value without a gap at gapRatio zero', function (): void {
    $geometry = new ChartGeometry([2, 4], 120, 60, 10);

    expect($geometry->bars(0.0))->toBe([
        [10.0, 30.0, 50.0, 20.0],
        [60.0, 10.0, 50.0, 40.0],
    ]);
});

it('scales bar heights from a zero baseline with the smallest bar above zero', function (): void {
    $bars = (new ChartGeometry([10, 20, 30], 120, 60, 10))->bars();

    expect($bars[0][3])->toBeGreaterThan(0.0)
        ->and($bars[0][3])->toEqualWithDelta($bars[2][3] / 3, 0.01)
        ->and($bars[1][3])->toEqualWithDelta($bars[2][3] * 2 / 3, 0.01)
        ->and($bars[2][3])->toBe(40.0);
});

it('draws a negative bar on the other side of the zero baseline', function (): void {
    $bars = (new ChartGeometry([-10, 10], 120, 60, 10))->bars();

    expect($bars[0][1])->toBe(30.0)
        ->and($bars[0][3])->toBe(20.0)
        ->and($bars[1][1])->toBe(10.0)
        ->and($bars[0][1])->toBeGreaterThan($bars[1][1]);
});

it('gives a constant positive series equal non-zero bars', function (): void {
    $bars = (new ChartGeometry([5, 5], 120, 60, 10))->bars();

    expect($bars[0][3])->toBe(40.0)
        ->and($bars[1][3])->toBe(40.0)
        ->and($bars[0][1])->toBe($bars[1][1]);
});

it('leaves a gap between bar rectangles by default', function (): void {
    $bars = (new ChartGeometry([2, 4], 120, 60, 10))->bars();

    expect($bars)->toHaveCount(2)
        ->and($bars[0][0])->toBeGreaterThan(10.0)
        ->and($bars[0][2])->toBeLessThan(50.0)
        ->and($bars[1][0])->toBeGreaterThan($bars[0][0]);
});

it('returns the requested number of evenly spaced y ticks', function (): void {
    $geometry = new ChartGeometry([0, 12]);

    expect($geometry->ticks(4))->toBe([0.0, 4.0, 8.0, 12.0])
        ->and($geometry->ticks(3))->toBe([0.0, 6.0, 12.0]);
});

it('derives the line and its ticks from one zero baseline', function (): void {
    $geometry = new ChartGeometry([10, 20, 30], 120, 60, 10);

    expect($geometry->ticks(4))->toBe([0.0, 10.0, 20.0, 30.0])
        ->and($geometry->yFor(20.0))->toBe($geometry->points()[1][1])
        ->and($geometry->path())->toBe('M 10 36.67 L 60 23.33 L 110 10');
});

it('zooms the line and its ticks to the data range with a min baseline', function (): void {
    $geometry = new ChartGeometry([10, 20, 30], 120, 60, 10, 'min');

    expect($geometry->path())->toBe('M 10 50 L 60 30 L 110 10')
        ->and($geometry->ticks(3))->toBe([10.0, 20.0, 30.0])
        ->and($geometry->yFor(20.0))->toBe($geometry->points()[1][1]);
});

it('keeps a negative series on a min..max domain that straddles zero', function (): void {
    $geometry = new ChartGeometry([-10, 10], 120, 60, 10);

    expect($geometry->ticks(3))->toBe([-10.0, 0.0, 10.0])
        ->and($geometry->yFor(0.0))->toBeGreaterThan($geometry->points()[1][1])
        ->and($geometry->yFor(0.0))->toBeLessThan($geometry->points()[0][1])
        ->and($geometry->bars()[0][1])->toBe($geometry->yFor(0.0));
});
