<?php

namespace Inilim\Tool\Test\Method\PF;

use Inilim\Tool\PF;
use Inilim\Tool\VD;

// TODO more tests
class preg_error_clear_lastTest extends \Inilim\Tool\Test\TestCase
{
    function test()
    {
        $this->assertSame(0, \preg_last_error());
        \preg_match('//u', \substr('п', 0, 1)); // trigger soft error
        $this->assertNotSame(0, \preg_last_error());
        PF::preg_error_clear_last();
        $this->assertSame(0, \preg_last_error());
    }
}
