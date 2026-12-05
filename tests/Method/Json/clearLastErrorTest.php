<?php

namespace Inilim\Tool\Test\Method\Json;

use Inilim\Tool\Json;
use Inilim\Tool\Test\TestCase;

/**
 */
class clearLastErrorTest extends TestCase
{
    function test()
    {
        $invalidByte = \substr('п', 0, 1);

        $this->assertSame(false, \json_last_error() !== \JSON_ERROR_NONE);

        \json_encode($invalidByte);

        $this->assertSame(true, \json_last_error() !== \JSON_ERROR_NONE);

        Json::clearLastError();

        $this->assertSame(false, \json_last_error() !== \JSON_ERROR_NONE);
    }
}
