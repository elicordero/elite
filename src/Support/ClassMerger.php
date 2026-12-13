<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support;

interface ClassMerger
{
    /**
     * @param  list<string>  $classes  Ordered from lowest to highest precedence.
     */
    public function merge(array $classes): string;
}
