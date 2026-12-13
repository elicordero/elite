<?php

declare(strict_types=1);

use EliCordero\Ui\Tests\Fixtures\Livewire\FieldValidationForm;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;

beforeEach(function (): void {
    $this->app->register(LivewireServiceProvider::class);

    $this->withFixtures(dirname(__DIR__).'/Fixtures/views/components');

    $this->app['view']->addLocation(dirname(__DIR__).'/Fixtures/views');
});

function uiFieldBag(array $messages, string $name = 'default'): ViewErrorBag
{
    $errors = new ViewErrorBag;
    $errors->put($name, new MessageBag($messages));

    return $errors;
}

function uiFieldNestedBag(): ViewErrorBag
{
    $bag = new MessageBag;
    $bag->merge(['fields' => ['email' => ['The nested email is invalid.']]]);

    $errors = new ViewErrorBag;
    $errors->put('default', $bag);

    return $errors;
}

function uiFieldShareErrors(ViewErrorBag $errors): ViewErrorBag
{
    view()->share('errors', $errors);

    return $errors;
}

function uiFieldInput(string $html): string
{
    preg_match('/<input\b[^>]*>/', $html, $matches);

    return $matches[0] ?? '';
}

it('composes label, description and control in order and omits absent parts', function (): void {
    $html = (string) Blade::render(
        '<ui:field name="email" label="Email" badge="New" description="Help text" required>control</ui:field>',
    );

    expect($html)
        ->toContain('Email')
        ->toContain('New')
        ->toContain(__('ui::messages.required'))
        ->toContain('Help text')
        ->toContain('control');

    expect(strpos($html, 'Email'))->toBeLessThan(strpos($html, 'Help text'));
    expect(strpos($html, 'Help text'))->toBeLessThan(strpos($html, 'control'));

    $bare = (string) Blade::render('<ui:field>only</ui:field>');

    expect($bare)
        ->toContain('only')
        ->not->toContain('<label')
        ->not->toContain('-description');
});

it('stacks the label in block and places it beside the control in inline', function (): void {
    $block = (string) Blade::render('<ui:field variant="block">x</ui:field>');
    $inline = (string) Blade::render('<ui:field variant="inline">x</ui:field>');

    expect($block)
        ->toContain('flex-col')
        ->not->toContain('items-center gap-3');

    expect($inline)
        ->toContain('items-center gap-3')
        ->not->toContain('flex-col');
});

it('associates the label with the control id produced by the convention', function (): void {
    $html = (string) Blade::render('<ui:field name="email" label="Email"><ui:field-probe /></ui:field>');

    preg_match('/<label[^>]*for="([^"]*)"/', $html, $label);
    preg_match('/<input[^>]*id="([^"]*)"/', $html, $input);

    expect($label[1] ?? null)->toBe('email')
        ->and($input[1] ?? null)->toBe('email');
});

it('renders only the error matching the given name', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['The email is invalid.']]));

    $matching = (string) Blade::render('<ui:field.error name="email" />');
    $other = (string) Blade::render('<ui:field.error name="phone" />');

    expect($matching)->toContain('The email is invalid.')
        ->and(trim($other))->toBe('');
});

it('resolves a dotted name deeply by default and literally without deep', function (): void {
    uiFieldShareErrors(uiFieldNestedBag());

    $deep = (string) Blade::render('<ui:field.error name="fields.email" />');
    $literal = (string) Blade::render('<ui:field.error name="fields.email" :deep="false" />');

    expect($deep)->toContain('The nested email is invalid.')
        ->and(trim($literal))->toBe('');
});

it('lets an explicit message override the error bag', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['From the bag.']]));

    $html = (string) Blade::render('<ui:field.error name="email" message="Use a work address" />');

    expect($html)
        ->toContain('Use a work address')
        ->not->toContain('From the bag.');
});

it('marks a nested control invalid and points it at the message id', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['The email is invalid.']]));

    $html = (string) Blade::render('<ui:field name="email"><ui:field-probe /></ui:field>');

    expect(uiFieldInput($html))
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="email-error"');
});

it('references description and error together then only the description once the error clears', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['The email is invalid.']]));

    $withError = (string) Blade::render('<ui:field name="email" description="Help text"><ui:field-probe /></ui:field>');

    expect(uiFieldInput($withError))->toContain('aria-describedby="email-description email-error"');

    uiFieldShareErrors(new ViewErrorBag);

    $cleared = (string) Blade::render('<ui:field name="email" description="Help text"><ui:field-probe /></ui:field>');

    expect(uiFieldInput($cleared))
        ->toContain('aria-describedby="email-description"')
        ->not->toContain('email-error');
});

it('shows a required indicator and announces required on the control', function (): void {
    $html = (string) Blade::render('<ui:field name="email" label="Email" required><ui:field-probe /></ui:field>');

    expect($html)
        ->toContain(__('ui::messages.required'))
        ->and(uiFieldInput($html))->toContain('aria-required="true"');
});

it('reads a named error bag instead of the default one', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['This email is already registered.']], 'registration'));

    $named = (string) Blade::render('<ui:field.error name="email" bag="registration" />');
    $default = (string) Blade::render('<ui:field.error name="email" />');

    expect($named)->toContain('This email is already registered.')
        ->and(trim($default))->toBe('');
});

it('emits no element or identifier without a matching error', function (): void {
    uiFieldShareErrors(new ViewErrorBag);

    $html = (string) Blade::render('<ui:field.error name="email" />');

    expect(trim($html))->toBe('')
        ->and($html)->not->toContain('email-error');
});

it('inherits name, required and invalid from the field without repetition', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['The email is invalid.']]));

    $html = (string) Blade::render(
        '<ui:field name="email" description="Help text" required><ui:field-probe /></ui:field>',
    );

    expect(uiFieldInput($html))
        ->toContain('name="email"')
        ->toContain('id="email"')
        ->toContain('aria-required="true"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="email-description email-error"');
});

it('keeps a standalone control working with an explicit name and its own errors', function (): void {
    uiFieldShareErrors(uiFieldBag(['email' => ['The email is invalid.']]));

    $withErrors = (string) Blade::render('<ui:field-probe name="email" />');

    expect(uiFieldInput($withErrors))
        ->toContain('name="email"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="email-error"');

    $clean = (string) Blade::render('<ui:field-probe name="phone" />');

    expect(uiFieldInput($clean))
        ->not->toContain('aria-invalid')
        ->not->toContain('aria-describedby');
});

it('reflects a real Livewire validation error on the composed field', function (): void {
    $component = Livewire::test(FieldValidationForm::class)
        ->set('email', 'not-an-email')
        ->call('save');

    $message = (string) __('validation.email', ['attribute' => 'email']);
    $html = (string) $component->html(true);

    expect(uiFieldInput($html))
        ->toContain('name="email"')
        ->toContain('aria-required="true"')
        ->toContain('aria-invalid="true"')
        ->toContain('aria-describedby="email-description email-error"');

    expect($html)
        ->toContain('id="email-error"')
        ->toContain($message);

    $component->set('email', 'ada@example.com')->call('save');

    $html = (string) $component->html(true);

    expect($html)
        ->not->toContain('id="email-error"')
        ->and(uiFieldInput($html))
        ->toContain('aria-describedby="email-description"')
        ->not->toContain('aria-invalid');
});
