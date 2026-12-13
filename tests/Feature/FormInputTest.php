<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Livewire\Component;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

final class FormInputRoundTripFixture extends Component
{
    public string $email = '';

    public function render(): string
    {
        return <<<'BLADE'
        <div>
            <ui:input name="email" value="{{ $email }}" wire:model.blur="email" />
        </div>
        BLADE;
    }
}

beforeEach(function (): void {
    $this->app->register(LivewireServiceProvider::class);
});

function uiFormControlInputTag(string $html): string
{
    preg_match('/<input\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

function uiFormControlTextareaTag(string $html): string
{
    preg_match('/<textarea\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

/**
 * @return list<string>
 */
function uiFormControlClasses(string $tag): array
{
    preg_match('/\bclass="([^"]*)"/', $tag, $matches);

    return preg_split('/\s+/', trim($matches[1] ?? '')) ?: [];
}

function uiFormControlErrors(array $messages): ViewErrorBag
{
    $errors = new ViewErrorBag;
    $errors->put('default', new MessageBag($messages));

    view()->share('errors', $errors);

    return $errors;
}

it('renders a real input carrying every forwarded attribute', function (): void {
    $tag = uiFormControlInputTag((string) Blade::render(
        '<ui:input id="email" name="email" data-test="mail" aria-label="Email" type="email" disabled />',
    ));

    expect($tag)
        ->toStartWith('<input')
        ->toContain('id="email"')
        ->toContain('name="email"')
        ->toContain('data-test="mail"')
        ->toContain('aria-label="Email"')
        ->toContain('type="email"')
        ->toContain('disabled="disabled"');
});

it('forwards wire:model verbatim to the input and never to a wrapper', function (): void {
    $html = (string) Blade::render(
        '<ui:input name="email" label="Email" description="Help text" wire:model="email" />',
    );
    $tag = uiFormControlInputTag($html);

    expect($tag)->toContain('wire:model="email"')
        ->and(str_replace($tag, '', $html))->not->toContain('wire:model');
});

it('applies the declared size steps and defaults to base', function (): void {
    $steps = [
        'xs' => ['h-7', 'text-xs'],
        'sm' => ['h-8', 'text-sm'],
        'base' => ['h-9', 'text-sm'],
    ];

    foreach ($steps as $size => $tokens) {
        $classes = uiFormControlClasses(uiFormControlInputTag(
            (string) Blade::render('<ui:input size="'.$size.'" />'),
        ));

        foreach ($tokens as $token) {
            expect($classes)->toContain($token);
        }
    }

    expect(uiFormControlClasses(uiFormControlInputTag((string) Blade::render('<ui:input />'))))
        ->toBe(uiFormControlClasses(uiFormControlInputTag((string) Blade::render('<ui:input size="base" />'))))
        ->toContain('h-9');
});

it('derives the invalid state from the bound property errors', function (): void {
    uiFormControlErrors(['email' => ['The email is invalid.']]);

    $tag = uiFormControlInputTag((string) Blade::render('<ui:input name="email" />'));

    expect($tag)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="email-error"');
});

it('lets an explicit invalid prop win without an error', function (): void {
    $tag = uiFormControlInputTag((string) Blade::render('<ui:input name="email" invalid />'));

    expect($tag)->toContain('aria-invalid="true"');
});

it('keeps disabled and readonly distinct', function (): void {
    $disabled = uiFormControlInputTag((string) Blade::render('<ui:input name="email" disabled />'));
    $readonly = uiFormControlInputTag((string) Blade::render('<ui:input name="email" readonly />'));

    expect($disabled)
        ->toContain('disabled="disabled"')
        ->not->toContain('readonly=');

    expect($readonly)
        ->toContain('readonly="readonly"')
        ->not->toContain('disabled=');
});

it('composes label and description through the shorthand', function (): void {
    $html = (string) Blade::render(
        '<ui:input name="email" label="Email" badge="New" description="Help text" wire:model="email" />',
    );
    $tag = uiFormControlInputTag($html);

    expect($tag)
        ->toContain('id="email"')
        ->toContain('aria-describedby="email-description"');

    expect($html)
        ->toContain('<label')
        ->toContain('for="email"')
        ->toContain('Email')
        ->toContain('New')
        ->toContain('id="email-description"')
        ->toContain('Help text');

    expect(strpos($html, 'Email'))->toBeLessThan(strpos($html, 'Help text'));
    expect(strpos($html, 'Help text'))->toBeLessThan(strpos($html, $tag));
});

it('renders a bare input when no shorthand is given', function (): void {
    $html = trim((string) Blade::render('<ui:input name="email" wire:model="email" />'));

    expect($html)
        ->toStartWith('<input')
        ->not->toContain('<div')
        ->not->toContain('<label')
        ->not->toContain('-description');
});

it('associates the shorthand label with the control id', function (): void {
    $html = (string) Blade::render('<ui:input name="email" label="Email" />');

    preg_match('/<label[^>]*for="([^"]*)"/', $html, $label);
    preg_match('/<input[^>]*id="([^"]*)"/', $html, $input);

    expect($label[1] ?? null)->toBe('email')
        ->and($input[1] ?? null)->toBe('email');
});

it('renders a textarea with default rows and vertical resize', function (): void {
    $tag = uiFormControlTextareaTag((string) Blade::render('<ui:textarea name="bio" />'));

    expect($tag)
        ->toStartWith('<textarea')
        ->toContain('rows="4"');

    expect(uiFormControlClasses($tag))->toContain('resize-y');
});

it('maps every resize value to its direction', function (): void {
    $directions = [
        'vertical' => 'resize-y',
        'horizontal' => 'resize-x',
        'both' => 'resize',
        'none' => 'resize-none',
    ];

    foreach ($directions as $resize => $class) {
        $tag = uiFormControlTextareaTag(
            (string) Blade::render('<ui:textarea name="bio" resize="'.$resize.'" />'),
        );

        expect(uiFormControlClasses($tag))->toContain($class);
    }

    expect(uiFormControlClasses(uiFormControlTextareaTag((string) Blade::render('<ui:textarea name="bio" />'))))
        ->toBe(uiFormControlClasses(uiFormControlTextareaTag((string) Blade::render('<ui:textarea name="bio" resize="vertical" />'))));
});

it('derives the textarea invalid state from the bound property errors', function (): void {
    uiFormControlErrors(['bio' => ['The bio is too long.']]);

    $tag = uiFormControlTextareaTag((string) Blade::render('<ui:textarea name="bio" />'));

    expect($tag)
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="bio-error"');
});

it('announces required controls to assistive tech', function (): void {
    $input = uiFormControlInputTag((string) Blade::render('<ui:input name="email" required />'));
    $textarea = uiFormControlTextareaTag((string) Blade::render('<ui:textarea name="bio" required />'));

    expect($input)->toContain('aria-required="true"')
        ->and($textarea)->toContain('aria-required="true"');
});

it('round-trips wire:model.blur through Livewire', function (): void {
    $component = Livewire::test(FormInputRoundTripFixture::class);

    expect(uiFormControlInputTag((string) $component->html(true)))
        ->toContain('wire:model.blur="email"')
        ->toContain('value=""');

    $component->set('email', 'ada@example.com');

    expect($component->get('email'))->toBe('ada@example.com')
        ->and(uiFormControlInputTag((string) $component->html(true)))
        ->toContain('value="ada@example.com"')
        ->toContain('wire:model.blur="email"');
});
