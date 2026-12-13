<?php

declare(strict_types=1);

use EliCordero\Ui\Ui;

it('ships variant data for every component that declares it', function (): void {
    $expected = [
        'button', 'input', 'textarea', 'select', 'label', 'checkbox', 'switch',
        'radio', 'badge', 'alert', 'card', 'separator', 'skeleton', 'spinner',
    ];

    $declared = array_keys((array) config('ui.variants'));

    foreach ($expected as $component) {
        expect($declared)->toContain($component);
    }
});

it('resolves phase one button names as aliases of the flux names', function (): void {
    $ui = app(Ui::class);

    expect($ui->classes('button', 'default'))->toBe($ui->classes('button', 'primary'))
        ->and($ui->classes('button', 'secondary'))->toBe($ui->classes('button', 'subtle'))
        ->and($ui->classes('button', 'destructive'))->toBe($ui->classes('button', 'danger'))
        ->and($ui->classes('button', 'link'))->not->toBe($ui->classes('button', 'ghost'));
});

it('defaults the button to the outline variant and base size', function (): void {
    $ui = app(Ui::class);

    expect($ui->classes('button'))->toBe($ui->classes('button', 'outline', 'base'));
});

it('declares every icon size step', function (): void {
    expect(array_keys((array) config('ui.icons.sizes')))->toBe(['xs', 'sm', 'base', 'lg'])
        ->and(config('ui.icons.set'))->toBe('lucide');
});
