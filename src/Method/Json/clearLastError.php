<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Json;

/**
 * @author inilim/tools
 */
function clearLastError(): void
{
    if (!\Inilim\Tool\Method\Json\hasError()) {
        return;
    }

    \json_encode('');
}
