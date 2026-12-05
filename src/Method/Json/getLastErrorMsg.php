<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Json;

function getLastErrorMsg(): string
{
    return \json_last_error_msg();
}
