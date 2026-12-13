<?php

declare(strict_types=1);

namespace EliCordero\Ui\Tests\Fixtures\Livewire;

use Livewire\Component;

final class BoundInput extends Component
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

    public function view(): string
    {
        return 'livewire.bound-input';
    }
}
