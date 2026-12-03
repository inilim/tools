<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Obj as _Obj;

/**
 * Generated typed closure accessors for \Inilim\Tool\Obj.
 */
final class Obj
{
    /**
     * @author inilim
     * @template TValue
     * @return \Closure(iterable<TKey,TValue> $iterable, positive-int $size, bool $preserve_keys = true): \Generator
     */
    static function chunkIterator(): \Closure
    {
        $closure = _Obj::__asClosure('chunkIterator');
        /** @var \Closure(iterable<TKey,TValue> $iterable, positive-int $size, bool $preserve_keys = true): \Generator $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * 
     * @psalm-import-type Return_getCollectionThrowable from \TypeObj
     * @return \Closure(string $message = '', int $code = 0, ?int $line = null, ?string $file = null, ?\Throwable $previous = null): object
     */
    static function getCollectionThrowable(): \Closure
    {
        $closure = _Obj::__asClosure('getCollectionThrowable');
        /** @var \Closure(string $message = '', int $code = 0, ?int $line = null, ?string $file = null, ?\Throwable $previous = null): object $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author inilim
     * @throws \InvalidArgumentException
     * @return \Closure(string $pathToDir, bool $skipDots = true): \RecursiveIteratorIterator<string,\SplFileInfo>
     */
    static function iteratorFilesRecursive(): \Closure
    {
        $closure = _Obj::__asClosure('iteratorFilesRecursive');
        /** @var \Closure(string $pathToDir, bool $skipDots = true): \RecursiveIteratorIterator<string,\SplFileInfo> $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @throws \InvalidArgumentException
     * @return \Closure(iterable ...$iterables): \Generator
     */
    static function multipleIteratorMap(): \Closure
    {
        $closure = _Obj::__asClosure('multipleIteratorMap');
        /** @var \Closure(iterable ...$iterables): \Generator $closure */
        return $closure;
    }

    /**
     * @author inilim
     * 
     * @desc Такой итератор реализует функциональность «заглядывания вперед и занад» (peek/lookback).
     * @template TValue
     * @return \Closure(iterable<TKey,TValue> $iterator): \Generator
     */
    static function peekBackIterator(): \Closure
    {
        $closure = _Obj::__asClosure('peekBackIterator');
        /** @var \Closure(iterable<TKey,TValue> $iterator): \Generator $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string|string[] $pattern, string|string[] $subject, int $limit = -1, int $flags = 0): \Generator
     */
    static function pregReplaceCallbackGenerator(): \Closure
    {
        $closure = _Obj::__asClosure('pregReplaceCallbackGenerator');
        /** @var \Closure(string|string[] $pattern, string|string[] $subject, int $limit = -1, int $flags = 0): \Generator $closure */
        return $closure;
    }

    /**
     * @author inilim
     * 
     * @throws \ErrorException
     * @return \Closure(int $start, int $end, int $step = 1): \Generator<int,int>
     */
    static function rangeInt(): \Closure
    {
        $closure = _Obj::__asClosure('rangeInt');
        /** @var \Closure(int $start, int $end, int $step = 1): \Generator<int,int> $closure */
        return $closure;
    }

    /**
     * @template T of \Throwable
     * @return \Closure(T $e, string $file, int $line): object
     */
    static function rewriteLocationException(): \Closure
    {
        $closure = _Obj::__asClosure('rewriteLocationException');
        /** @var \Closure(T $e, string $file, int $line): object $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $format = '', array $values = [], class-string<T>|T $classOrObj = \Exception::class, array $args = []): \Throwable
     */
    static function sprintfException(): \Closure
    {
        $closure = _Obj::__asClosure('sprintfException');
        /** @var \Closure(string $format = '', array $values = [], class-string<T>|T $classOrObj = \Exception::class, array $args = []): \Throwable $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $format = '', array $values = [], array $args = []): \InvalidArgumentException
     */
    static function sprintfInvalidArgumentException(): \Closure
    {
        $closure = _Obj::__asClosure('sprintfInvalidArgumentException');
        /** @var \Closure(string $format = '', array $values = [], array $args = []): \InvalidArgumentException $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $format = '', array $values = [], array $args = []): \LogicException
     */
    static function sprintfLogicException(): \Closure
    {
        $closure = _Obj::__asClosure('sprintfLogicException');
        /** @var \Closure(string $format = '', array $values = [], array $args = []): \LogicException $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $format = '', array $values = [], array $args = []): \RuntimeException
     */
    static function sprintfRuntimeException(): \Closure
    {
        $closure = _Obj::__asClosure('sprintfRuntimeException');
        /** @var \Closure(string $format = '', array $values = [], array $args = []): \RuntimeException $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $string, string $separator): \Generator
     */
    static function stringAndSeparatorGenerator(): \Closure
    {
        $closure = _Obj::__asClosure('stringAndSeparatorGenerator');
        /** @var \Closure(string $string, string $separator): \Generator $closure */
        return $closure;
    }

    /**
     * @deprecated use Arr::from
     * @author mohammadrasoulasghari <https://github.com/mohammadrasoulasghari>
     * Convert a Traversable to an array, or return the original value if not Traversable.
     * @template T of mixed
     * @return \Closure(T $value)
     */
    static function toArrayIfTraversable(): \Closure
    {
        $closure = _Obj::__asClosure('toArrayIfTraversable');
        /** @var \Closure(T $value) $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template T of mixed
     * @return \Closure(\Traversable<T> $obj): array
     */
    static function unpuckTraversableRecursive(): \Closure
    {
        $closure = _Obj::__asClosure('unpuckTraversableRecursive');
        /** @var \Closure(\Traversable<T> $obj): array $closure */
        return $closure;
    }

}