<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Json;

/**
 * @param \JSON_* $flags
 * @return mixed[]
 * 
 * @throws \RuntimeException
 */
function decodeAsArrayOrFail(string $json, int $flags = 0, int $depth = 512): array
{
    $value = \Inilim\Tool\Method\Json\decode($json, true, $depth, $flags);
    if (\is_array($value)) {
        return $value;
    }
    throw new \RuntimeException(\sprintf(
        'Expected decoded JSON to be an array, got %s.',
        \gettype($value),
    ));
}
