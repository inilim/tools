<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Check;

/**
 * @author inilim/tools
 */
function encodingUtf8(string $string): bool
{
    $isValid = \preg_match('//u', $string) === 1;
    if (false === $isValid) {
        \Inilim\Tool\Method\PF\preg_error_clear_last();
    }
    return $isValid;
}
