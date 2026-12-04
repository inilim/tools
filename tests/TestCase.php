<?php

namespace Inilim\Tool\Test;

class TestCase extends \PHPUnit\Framework\TestCase
{
    static function setUpBeforeClass(): void
    {
        try {
            require_once __DIR__ . '/../bootstrap.dev.php';
        } catch (\RuntimeException $e) {
            if (\strpos($e->getMessage(), 'Composer detected issues in your platform') === false) {
                throw $e;
            }
        }
    }
}
