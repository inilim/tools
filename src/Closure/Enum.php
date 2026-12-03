<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Enum as _Enum;

/**
 * Generated typed closure accessors for \Inilim\Tool\Enum.
 */
final class Enum
{
    /**
     * @author Inilim
     * @throws \InvalidArgumentException
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum): T[]
     */
    static function cases(): \Closure
    {
        $closure = _Enum::__asClosure('cases');
        /** @var \Closure(class-string<T>|T $enum): T[] $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure($enum): int
     */
    static function count(): \Closure
    {
        $closure = _Enum::__asClosure('count');
        /** @var \Closure($enum): int $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum)
     */
    static function firstValue(): \Closure
    {
        $closure = _Enum::__asClosure('firstValue');
        /** @var \Closure(class-string<T>|T $enum) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @throws \Exception
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum, string $name, bool $caseInsensitive = false): T
     */
    static function fromName(): \Closure
    {
        $closure = _Enum::__asClosure('fromName');
        /** @var \Closure(class-string<T>|T $enum, string $name, bool $caseInsensitive = false): T $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @throws \Exception
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum, int|string $value, bool $caseInsensitive = false): T
     */
    static function fromValue(): \Closure
    {
        $closure = _Enum::__asClosure('fromValue');
        /** @var \Closure(class-string<T>|T $enum, int|string $value, bool $caseInsensitive = false): T $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure($enum, string $name, bool $caseInsensitive = false)
     */
    static function hasName(): \Closure
    {
        $closure = _Enum::__asClosure('hasName');
        /** @var \Closure($enum, string $name, bool $caseInsensitive = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum, $value, bool $caseInsensitive = false)
     */
    static function hasValue(): \Closure
    {
        $closure = _Enum::__asClosure('hasValue');
        /** @var \Closure(class-string<T>|T $enum, $value, bool $caseInsensitive = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure($enum): bool
     */
    static function hasValues(): \Closure
    {
        $closure = _Enum::__asClosure('hasValues');
        /** @var \Closure($enum): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum)
     */
    static function head(): \Closure
    {
        $closure = _Enum::__asClosure('head');
        /** @var \Closure(class-string<T>|T $enum) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\UnitEnum $enum, array $haystack): bool
     */
    static function in(): \Closure
    {
        $closure = _Enum::__asClosure('in');
        /** @var \Closure(\UnitEnum $enum, array $haystack): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure($enum): bool
     */
    static function intValues(): \Closure
    {
        $closure = _Enum::__asClosure('intValues');
        /** @var \Closure($enum): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\UnitEnum $enum, object $needle): bool
     */
    static function is(): \Closure
    {
        $closure = _Enum::__asClosure('is');
        /** @var \Closure(\UnitEnum $enum, object $needle): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @deprecated use Check::enumCase
     * @psalm-assert-if-true \UnitEnum $value
     * @phpstan-assert-if-true \UnitEnum $value
     * @template T of mixed
     * @return \Closure($v): bool
     */
    static function isCase(): \Closure
    {
        $closure = _Enum::__asClosure('isCase');
        /** @var \Closure($v): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\UnitEnum $enum, object $needle): bool
     */
    static function isNot(): \Closure
    {
        $closure = _Enum::__asClosure('isNot');
        /** @var \Closure(\UnitEnum $enum, object $needle): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum)
     */
    static function last(): \Closure
    {
        $closure = _Enum::__asClosure('last');
        /** @var \Closure(class-string<T>|T $enum) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum)
     */
    static function lastValue(): \Closure
    {
        $closure = _Enum::__asClosure('lastValue');
        /** @var \Closure(class-string<T>|T $enum) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum): array
     */
    static function names(): \Closure
    {
        $closure = _Enum::__asClosure('names');
        /** @var \Closure(class-string<T>|T $enum): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\UnitEnum $enum, array $haystack): bool
     */
    static function notIn(): \Closure
    {
        $closure = _Enum::__asClosure('notIn');
        /** @var \Closure(\UnitEnum $enum, array $haystack): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum): array
     */
    static function options(): \Closure
    {
        $closure = _Enum::__asClosure('options');
        /** @var \Closure(class-string<T>|T $enum): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure($enum): bool
     */
    static function strValues(): \Closure
    {
        $closure = _Enum::__asClosure('strValues');
        /** @var \Closure($enum): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum, string $name, bool $caseInsensitive = false)
     */
    static function tryFromName(): \Closure
    {
        $closure = _Enum::__asClosure('tryFromName');
        /** @var \Closure(class-string<T>|T $enum, string $name, bool $caseInsensitive = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \BackedEnum
     * @return \Closure(class-string<T>|T $enum, int|string $value, bool $caseInsensitive = false)
     */
    static function tryFromValue(): \Closure
    {
        $closure = _Enum::__asClosure('tryFromValue');
        /** @var \Closure(class-string<T>|T $enum, int|string $value, bool $caseInsensitive = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum): ?string
     */
    static function typeValues(): \Closure
    {
        $closure = _Enum::__asClosure('typeValues');
        /** @var \Closure(class-string<T>|T $enum): ?string $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \UnitEnum
     * @return \Closure(class-string<T>|T $enum): array
     */
    static function values(): \Closure
    {
        $closure = _Enum::__asClosure('values');
        /** @var \Closure(class-string<T>|T $enum): array $closure */
        return $closure;
    }

}