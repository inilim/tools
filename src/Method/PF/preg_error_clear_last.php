<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\PF;

/**
 * @author inilim/tools
 */
function preg_error_clear_last(): void
{
    if (\preg_last_error() === \PREG_NO_ERROR) {
        return;
    }

    \preg_match('//', '');
}
