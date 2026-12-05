<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\PF;

/**
 * @author symfony/polyfill
 */
function preg_last_error_msg(): string
{
    if (\Inilim\Tool\Method\Check\php80()) {
        return \preg_last_error_msg();
    }

    switch (\preg_last_error()) {
        case \PREG_INTERNAL_ERROR:
            return 'Internal error';
        case \PREG_BAD_UTF8_ERROR:
            return 'Malformed UTF-8 characters, possibly incorrectly encoded';
        case \PREG_BAD_UTF8_OFFSET_ERROR:
            return 'The offset did not correspond to the beginning of a valid UTF-8 code point';
        case \PREG_BACKTRACK_LIMIT_ERROR:
            return 'Backtrack limit exhausted';
        case \PREG_RECURSION_LIMIT_ERROR:
            return 'Recursion limit exhausted';
        case \PREG_JIT_STACKLIMIT_ERROR:
            return 'JIT stack limit exhausted';
        case \PREG_NO_ERROR:
            return 'No error';
        default:
            return 'Unknown error';
    }
}
