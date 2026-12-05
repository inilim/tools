<?php

namespace Inilim\Tool\Test\Method\Check;

use Inilim\Tool\Check;
use Inilim\Tool\Test\TestCase;

// TODO more tests
class encodingUtf8Test extends TestCase
{
    function testValid()
    {
        $this->assertTrue(Check::encodingUtf8('привет'));
        $this->assertTrue(Check::encodingUtf8('hello'));
    }

    function testInvalid()
    {
        $invalidByte = \substr('п', 0, 1);

        $this->assertFalse(Check::encodingUtf8($invalidByte));
        $this->assertFalse(Check::encodingUtf8($invalidByte . 'hello'));
    }
}
