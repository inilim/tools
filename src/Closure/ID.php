<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\ID as _ID;

/**
 * Generated typed closure accessors for \Inilim\Tool\ID.
 */
final class ID
{
    /**
     * uniqid(more_entropy:true)
     * @see https://www.php.net/manual/ru/function.uniqid.php
     * @return \Closure(string $prefix = ''): string
     */
    static function uniqEntropy(): \Closure
    {
        $closure = _ID::__asClosure('uniqEntropy');
        /** @var \Closure(string $prefix = ''): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $uhex, int $version): string
     */
    static function uuidFromHex(): \Closure
    {
        $closure = _ID::__asClosure('uuidFromHex');
        /** @var \Closure(string $uhex, int $version): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $uuid): ?array
     */
    static function uuidSplit(): \Closure
    {
        $closure = _ID::__asClosure('uuidSplit');
        /** @var \Closure(string $uuid): ?array $closure */
        return $closure;
    }

    /**
     * @throws \InvalidArgumentException
     * @return \Closure(string $uuid): string
     */
    static function uuidToBytes(): \Closure
    {
        $closure = _ID::__asClosure('uuidToBytes');
        /** @var \Closure(string $uuid): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(): string
     */
    static function uuidv4(): \Closure
    {
        $closure = _ID::__asClosure('uuidv4');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(): string
     */
    static function uuidv7(): \Closure
    {
        $closure = _ID::__asClosure('uuidv7');
        /** @var \Closure(): string $closure */
        return $closure;
    }

}