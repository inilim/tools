<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Json;

/**
 * @param \JSON_* $flags
 * @return list<mixed>
 * 
 * @throws \RuntimeException
 */
function decodeAsListOrFail(string $json, int $flags = 0, int $depth = 512): array
{
    $value = \Inilim\Tool\Method\Json\decode($json, null, $depth, $flags);
    if (is_array($value) && \Inilim\Tool\Method\PF\array_is_list($value)) {
        return $value;
    }
    throw new \RuntimeException(\sprintf(
        'Expected decoded JSON to be an array list, got %s.',
        \gettype($value),
    ));
}
