<?php

declare(strict_types=1);

namespace EliCordero\Ui\Tests\Fixtures\Livewire;

use Livewire\Component;

final class ButtonFixture extends Component
{
    public int $count = 0;

    public function increment(): void
    {
        $this->count++;
    }

    public function view(): string
    {
        return 'livewire.button-fixture';
    }
}
