<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Check;

/**
 * @author Inilim
 * @psalm-assert-if-true iterable<true> $value
 * @phpstan-assert-if-true iterable<true> $value
 * 
 * @param mixed $value
 */
function allBoolTrue($value): bool
{
    if (!\is_iterable($value)) {
        return false;
    }

    foreach ($value as $entry) {
        if (true !== $entry) {
            return false;
        }
    }

    return true;
}
