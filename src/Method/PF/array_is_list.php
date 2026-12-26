<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\PF;

/**
 * @template T
 * @psalm-assert list<T> $array
 * @phpstan-assert list<T> $array
 */
function array_is_list(array $array): bool
{
    if (\Inilim\Tool\Method\Check\php81()) {
        return \array_is_list($array);
    }

    if ([] === $array || $array === \array_values($array)) {
        return true;
    }

    $nextKey = -1;

    foreach ($array as $k => $v) {
        if ($k !== ++$nextKey) {
            return false;
        }
    }

    return true;
}
