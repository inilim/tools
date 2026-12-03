<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Lar as _Lar;

/**
 * Generated typed closure accessors for \Inilim\Tool\Lar.
 */
final class Lar
{
    /**
     * Fill in data where it's missing.
     * @return \Closure(): \Closure
     */
    static function dataFill(): \Closure
    {
        $closure = _Lar::__asClosure('dataFill');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Remove / unset an item from an array or object using "dot" notation.
     * @return \Closure(): \Closure
     */
    static function dataForget(): \Closure
    {
        $closure = _Lar::__asClosure('dataForget');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Get an item from an array or object using "dot" notation.
     * @return \Closure(mixed $target, string|array|int|null $key, mixed $default = null)
     */
    static function dataGet(): \Closure
    {
        $closure = _Lar::__asClosure('dataGet');
        /** @var \Closure(mixed $target, string|array|int|null $key, mixed $default = null) $closure */
        return $closure;
    }

    /**
     * Set an item on an array or object using dot notation.
     * @return \Closure(): \Closure
     */
    static function dataSet(): \Closure
    {
        $closure = _Lar::__asClosure('dataSet');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Return the default value of the given value.
     * @template TValue
     * @return \Closure(TValue|\Closure(TArgs): TValue $value, TArgs ...$args)
     */
    static function value(): \Closure
    {
        $closure = _Lar::__asClosure('value');
        /** @var \Closure(TValue|\Closure(TArgs): TValue $value, TArgs ...$args) $closure */
        return $closure;
    }

}