<?php

declare(strict_types=1);

namespace EliCordero\Ui\Tests\Fixtures\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

final class FieldValidationForm extends Component
{
    public string $email = '';

    /**
     * @var array<string, array<int, string>>
     */
    protected array $rules = [
        'email' => ['required', 'email'],
    ];

    public function save(): void
    {
        $this->validate();
    }

    public function render(): View
    {
        return view()->file(__DIR__.'/field-validation-form.blade.php');
    }
}
