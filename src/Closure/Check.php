<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Check as _Check;

/**
 * Generated typed closure accessors for \Inilim\Tool\Check.
 */
final class Check
{
    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allArray(): \Closure
    {
        $closure = _Check::__asClosure('allArray');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allBool(): \Closure
    {
        $closure = _Check::__asClosure('allBool');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allBoolFalse(): \Closure
    {
        $closure = _Check::__asClosure('allBoolFalse');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allBoolTrue(): \Closure
    {
        $closure = _Check::__asClosure('allBoolTrue');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @psalm-pure
     * @return \Closure(mixed $value, array $values): bool
     */
    static function allInArray(): \Closure
    {
        $closure = _Check::__asClosure('allInArray');
        /** @var \Closure(mixed $value, array $values): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allNullOrArray(): \Closure
    {
        $closure = _Check::__asClosure('allNullOrArray');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allNullOrBool(): \Closure
    {
        $closure = _Check::__asClosure('allNullOrBool');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function allString(): \Closure
    {
        $closure = _Check::__asClosure('allString');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function arrAccess(): \Closure
    {
        $closure = _Check::__asClosure('arrAccess');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function arrLike(): \Closure
    {
        $closure = _Check::__asClosure('arrLike');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure($value, string $subString, bool $ingnoreCase = false): bool
     */
    static function contains(): \Closure
    {
        $closure = _Check::__asClosure('contains');
        /** @var \Closure($value, string $subString, bool $ingnoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @psalm-import-type Main_Countable from \TypeMain
     * @return \Closure($value): bool
     */
    static function countable(): \Closure
    {
        $closure = _Check::__asClosure('countable');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function dir(): \Closure
    {
        $closure = _Check::__asClosure('dir');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim/tools
     * @return \Closure(string $string): bool
     */
    static function encodingUtf8(): \Closure
    {
        $closure = _Check::__asClosure('encodingUtf8');
        /** @var \Closure(string $string): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of mixed
     * @return \Closure($v): bool
     */
    static function enumCase(): \Closure
    {
        $closure = _Check::__asClosure('enumCase');
        /** @var \Closure($v): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(): bool
     */
    static function existSqliteLib(): \Closure
    {
        $closure = _Check::__asClosure('existSqliteLib');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * INFO phpinfo берем из кеш файла
     * @author Inilim
     * @return \Closure(): bool
     */
    static function existSqliteLib_m2(): \Closure
    {
        $closure = _Check::__asClosure('existSqliteLib_m2');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function file(): \Closure
    {
        $closure = _Check::__asClosure('file');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author deepseek
     * @todo tests
     * @return \Closure(mixed $value): bool
     */
    static function hasFullwidthDigits(): \Closure
    {
        $closure = _Check::__asClosure('hasFullwidthDigits');
        /** @var \Closure(mixed $value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure($value): bool
     */
    static function httpHeaderName(): \Closure
    {
        $closure = _Check::__asClosure('httpHeaderName');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure($value): bool
     */
    static function httpHeaderValue(): \Closure
    {
        $closure = _Check::__asClosure('httpHeaderValue');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function intOrFloat(): \Closure
    {
        $closure = _Check::__asClosure('intOrFloat');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function intOrFloatOrFile(): \Closure
    {
        $closure = _Check::__asClosure('intOrFloatOrFile');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function intOrFloatOrString(): \Closure
    {
        $closure = _Check::__asClosure('intOrFloatOrString');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @template T of object
     * @return \Closure(object|string $value, array $classes): bool
     */
    static function isAnyOf(): \Closure
    {
        $closure = _Check::__asClosure('isAnyOf');
        /** @var \Closure(object|string $value, array $classes): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use Check::countable
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function isCountable(): \Closure
    {
        $closure = _Check::__asClosure('isCountable');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure(mixed $value, array $classes): bool
     */
    static function isInstanceOfAny(): \Closure
    {
        $closure = _Check::__asClosure('isInstanceOfAny');
        /** @var \Closure(mixed $value, array $classes): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function isIterable(): \Closure
    {
        $closure = _Check::__asClosure('isIterable');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function isJson(): \Closure
    {
        $closure = _Check::__asClosure('isJson');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @template T
     * @return \Closure($value): bool
     */
    static function isList(): \Closure
    {
        $closure = _Check::__asClosure('isList');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function isNonEmptyArray(): \Closure
    {
        $closure = _Check::__asClosure('isNonEmptyArray');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function iteratorAgg(): \Closure
    {
        $closure = _Check::__asClosure('iteratorAgg');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * Validate whether a given input is a Luhn number.
     * 
     * @see https://en.wikipedia.org/wiki/Luhn_algorithm
     * 
     * @author Alexander Gorshkov <mazanax@yandex.ru>
     * @author Danilo Correa <danilosilva87@gmail.com>
     * @author Henrique Moody <henriquemoody@gmail.com>
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function luhnNumber(): \Closure
    {
        $closure = _Check::__asClosure('luhnNumber');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($value): bool
     */
    static function multiLineString(): \Closure
    {
        $closure = _Check::__asClosure('multiLineString');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function natural(): \Closure
    {
        $closure = _Check::__asClosure('natural');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function notEmpty(): \Closure
    {
        $closure = _Check::__asClosure('notEmpty');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * check is valid regex
     * @author inilim
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function patternRegex(): \Closure
    {
        $closure = _Check::__asClosure('patternRegex');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php74(): \Closure
    {
        $closure = _Check::__asClosure('php74');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php80(): \Closure
    {
        $closure = _Check::__asClosure('php80');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php81(): \Closure
    {
        $closure = _Check::__asClosure('php81');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php82(): \Closure
    {
        $closure = _Check::__asClosure('php82');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php83(): \Closure
    {
        $closure = _Check::__asClosure('php83');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php84(): \Closure
    {
        $closure = _Check::__asClosure('php84');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php85(): \Closure
    {
        $closure = _Check::__asClosure('php85');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * equal to or greater than
     * @return \Closure(): bool
     */
    static function php86(): \Closure
    {
        $closure = _Check::__asClosure('php86');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function positiveFloat(): \Closure
    {
        $closure = _Check::__asClosure('positiveFloat');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function positiveFloatOrInt(): \Closure
    {
        $closure = _Check::__asClosure('positiveFloatOrInt');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function positiveInteger(): \Closure
    {
        $closure = _Check::__asClosure('positiveInteger');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use patternRegex
     * check is valid regex
     * @author inilim
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function regex(): \Closure
    {
        $closure = _Check::__asClosure('regex');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure(mixed $value, ?string $type = null): bool
     */
    static function resOrStr(): \Closure
    {
        $closure = _Check::__asClosure('resOrStr');
        /** @var \Closure(mixed $value, ?string $type = null): bool $closure */
        return $closure;
    }

    /**
     * @psalm-pure
     * @return \Closure(mixed $value, ?string $type = null): bool
     */
    static function resource(): \Closure
    {
        $closure = _Check::__asClosure('resource');
        /** @var \Closure(mixed $value, ?string $type = null): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function strOrArr(): \Closure
    {
        $closure = _Check::__asClosure('strOrArr');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function strOrBool(): \Closure
    {
        $closure = _Check::__asClosure('strOrBool');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function uuidv7(): \Closure
    {
        $closure = _Check::__asClosure('uuidv7');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * Checks if a value is a valid array key (int or string).
     * @psalm-pure
     * @return \Closure($value): bool
     */
    static function validArrayKey(): \Closure
    {
        $closure = _Check::__asClosure('validArrayKey');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

}