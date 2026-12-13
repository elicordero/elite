<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;

function otpXPath(string $html): DOMXPath
{
    libxml_use_internal_errors(true);

    $document = new DOMDocument;
    $document->loadHTML('<?xml encoding="utf-8" ?>'.$html);

    libxml_clear_errors();

    return new DOMXPath($document);
}

function otpInput(string $html): DOMElement
{
    $node = otpXPath($html)->query('//input')->item(0);

    if (! $node instanceof DOMElement) {
        throw new RuntimeException('The component rendered no input.');
    }

    return $node;
}

function otpRuntime(): string
{
    return (string) file_get_contents(dirname(__DIR__, 2).'/resources/js/ui-otp.js');
}

it('keeps the whole code in a single input', function (): void {
    $html = Blade::render('<ui:otp />');
    $xpath = otpXPath($html);

    expect($xpath->query('//input')->length)->toBe(1)
        ->and($xpath->query('//input/*')->length)->toBe(0)
        ->and($xpath->query('//*[@data-otp-digit]')->length)->toBe(0)
        ->and(otpInput($html)->getAttribute('type'))->toBe('text');
});

it('advertises one-time-code autocomplete and a numeric input mode', function (): void {
    $input = otpInput(Blade::render('<ui:otp />'));

    expect($input->getAttribute('autocomplete'))->toBe('one-time-code')
        ->and($input->getAttribute('inputmode'))->toBe('numeric')
        ->and(otpInput(Blade::render('<ui:otp autocomplete="off" />'))->getAttribute('autocomplete'))->toBe('off');
});

it('expresses the mode in the pattern attribute and in the sanitize rules', function (): void {
    $script = otpRuntime();

    expect(otpInput(Blade::render('<ui:otp />'))->getAttribute('pattern'))->toBe('[0-9]{6}')
        ->and(otpInput(Blade::render('<ui:otp mode="alpha" />'))->getAttribute('pattern'))->toBe('[A-Za-z]{6}')
        ->and(otpInput(Blade::render('<ui:otp mode="alphanumeric" />'))->getAttribute('pattern'))->toBe('[A-Za-z0-9]{6}')
        ->and($script)->toContain('numeric: /[^0-9]/g')
        ->toContain('alpha: /[^a-z]/gi')
        ->toContain('alphanumeric: /[^a-z0-9]/gi')
        ->toContain('sanitize: function')
        ->toContain('replace(strip,')
        ->toContain('slice(0, length)');
});

it('bounds the value to the configured length', function (): void {
    $custom = otpInput(Blade::render('<ui:otp :length="4" />'));

    expect(otpInput(Blade::render('<ui:otp />'))->getAttribute('maxlength'))->toBe('6')
        ->and($custom->getAttribute('maxlength'))->toBe('4')
        ->and($custom->getAttribute('pattern'))->toBe('[0-9]{4}')
        ->and(otpRuntime())->toContain('sanitize().length === length');
});

it('treats a paste as one value assignment', function (): void {
    $xpath = otpXPath(Blade::render('<ui:otp />'));
    $script = otpRuntime();
    $view = (string) file_get_contents(dirname(__DIR__, 2).'/resources/views/components/otp.blade.php');

    // No per-character fields and no focus-advance code: the native input event
    // carries the whole pasted value.
    expect($xpath->query('//input')->length)->toBe(1)
        ->and($view)->toContain('x-on:input')
        ->and($script)->toContain('onInput: function')
        ->toContain('this.$el.value = clean')
        ->not->toContain('nextElementSibling')
        ->not->toContain('focus()');
});

it('dispatches completion once per completed value and submits when asked', function (): void {
    $script = otpRuntime();

    expect($script)->toContain("this.\$dispatch('ui-otp-complete', { value: clean })")
        ->toContain('this.completed !== clean')
        ->toContain('this.completed = clean')
        ->toContain('if (submit && this.$el.form)')
        ->toContain('requestSubmit()')
        ->toContain('isComplete: function');

    $config = otpInput(Blade::render('<ui:otp submit />'))->getAttribute('x-data');

    expect($config)->toContain('uiOtp(')
        ->toContain('submit')
        ->toContain(':true');
});

it('masks the value in private mode', function (): void {
    expect(otpInput(Blade::render('<ui:otp private />'))->getAttribute('type'))->toBe('password')
        ->and(otpInput(Blade::render('<ui:otp :private="true" />'))->getAttribute('type'))->toBe('password')
        ->and(otpInput(Blade::render('<ui:otp />'))->getAttribute('type'))->toBe('text');
});

it('announces invalid and disabled states', function (): void {
    $invalid = otpInput(Blade::render('<ui:otp invalid />'));
    $disabled = otpInput(Blade::render('<ui:otp disabled />'));
    $plain = otpInput(Blade::render('<ui:otp />'));

    expect($invalid->getAttribute('aria-invalid'))->toBe('true')
        ->and($invalid->hasAttribute('disabled'))->toBeFalse()
        ->and($disabled->hasAttribute('disabled'))->toBeTrue()
        ->and($disabled->getAttribute('aria-invalid'))->toBe('')
        ->and($plain->hasAttribute('disabled'))->toBeFalse()
        ->and($plain->hasAttribute('aria-invalid'))->toBeFalse();
});

it('lands the wire:model binding on the otp input', function (): void {
    $html = Blade::render('<ui:otp wire:model="code" />');
    $xpath = otpXPath($html);

    // One input, and the binding sits on the same tag that runs uiOtp.
    expect($xpath->query('//input')->length)->toBe(1)
        ->and($html)->toContain('wire:model="code"');

    preg_match('/<input\b[^>]*>/', $html, $match);

    expect($match[0] ?? '')->toContain('wire:model="code"')
        ->toContain('x-data="uiOtp(')
        ->toContain('maxlength="6"');
});

it('applies the otp variant classes from config', function (): void {
    $class = otpInput(Blade::render('<ui:otp />'))->getAttribute('class');

    expect($class)->toContain('tracking-[0.5em]')
        ->toContain('text-center')
        ->and(otpInput(Blade::render('<ui:otp size="sm" />'))->getAttribute('class'))->toContain('h-8');
});

it('ships a dependency-free runtime that registers uiOtp once', function (): void {
    $script = otpRuntime();

    expect($script)->toContain("window.Ui.register('uiOtp'")
        ->toContain('if (!window.Ui)')
        ->not->toContain('import ')
        ->not->toContain('Alpine.start')
        ->not->toContain('alpinejs')
        ->and(substr_count($script, 'Ui.register('))->toBe(1);
});
