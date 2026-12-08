<?php

declare(strict_types=1);

namespace Inilim\Tool\Method\Str;

/**
 */
function removeEmptyLines(string $s): string
{
    if ('' === $s) {
        return '';
    }

    // Validate UTF-8 without ext-mbstring: preg_match('//u') returns 1 only
    // when the string is valid UTF-8, false otherwise.
    if (\Inilim\Tool\Method\Check\encodingUtf8($s)) {
        $inv    = \Inilim\Tool\Method\LarStr\__state()::INVISIBLE_CHARACTERS;
        $result = \preg_replace(
            [
                '/(*ANYCRLF)^[' . $inv . ']*(\r\n|\n|\r)/um',
                '/(*ANYCRLF)(\r\n|\n|\r)[' . $inv . ']+\z/u',
                '/(*ANYCRLF)\A[' . $inv . ']+\z/u',
            ],
            ['', '$1', ''],
            $s
        );
        return $result ?? $s;
    }

    // Non-UTF-8 fallback: only ASCII whitespace + NBSP byte (0xA0)
    $result = \preg_replace(
        [
            '/(*ANYCRLF)^[\x09\x20\xA0]*(\r\n|\n|\r)/m',
            '/(*ANYCRLF)(\r\n|\n|\r)[\x09\x20\xA0]+\z/',
            '/(*ANYCRLF)\A[\x09\x20\xA0]+\z/',
        ],
        ['', '$1', ''],
        $s
    );
    return $result ?? $s;
}
