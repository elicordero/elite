<?php

declare(strict_types=1);

namespace EliCordero\Ui\Support\Mergers;

use EliCordero\Ui\Support\ClassMerger;
use Illuminate\Support\Arr;

/**
 * Keeps every class in precedence order and removes exact duplicates.
 * Conflicting utilities are not resolved; bind another ClassMerger to do that.
 */
final class ConcatenationMerger implements ClassMerger
{
    public function merge(array $classes): string
    {
        $tokens = [];

        foreach ($classes as $class) {
            foreach (preg_split('/\s+/', trim($class)) ?: [] as $token) {
                if ($token !== '' && ! in_array($token, $tokens, true)) {
                    $tokens[] = $token;
                }
            }
        }

        return Arr::toCssClasses($tokens);
    }
}
