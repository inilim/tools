<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Zip as _Zip;

/**
 * Generated typed closure accessors for \Inilim\Tool\Zip.
 */
final class Zip
{
    /**
     * @author inilim
     * @todo tests
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @psalm-import-type Return_extractByCallable from \TypeZip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, callable(TYPE_ZIP_STAT_ITEM):bool $predicate, ?string $dir = null): ?array
     */
    static function extractByCallable(): \Closure
    {
        $closure = _Zip::__asClosure('extractByCallable');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, callable(TYPE_ZIP_STAT_ITEM):bool $predicate, ?string $dir = null): ?array $closure */
        return $closure;
    }

    /**
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @todo tests
     * @throws \InvalidArgumentException
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, callable(TYPE_ZIP_STAT_ITEM):bool $predicate): ?array
     */
    static function findAllByCallable(): \Closure
    {
        $closure = _Zip::__asClosure('findAllByCallable');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, callable(TYPE_ZIP_STAT_ITEM):bool $predicate): ?array $closure */
        return $closure;
    }

    /**
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @todo tests
     * @throws \InvalidArgumentException
     * @return \Closure(string|\ZipArchive $pathToFileOrZip, callable(TYPE_ZIP_STAT_ITEM):bool $predicate, mixed $valueBreak = null): ?array
     */
    static function findByFilter(): \Closure
    {
        $closure = _Zip::__asClosure('findByFilter');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip, callable(TYPE_ZIP_STAT_ITEM):bool $predicate, mixed $valueBreak = null): ?array $closure */
        return $closure;
    }

    /**
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @todo tests
     * @throws \InvalidArgumentException
     * @return \Closure(string|\ZipArchive $source, callable(TYPE_ZIP_STAT_ITEM):bool $predicate, mixed $valueBreak = null): ?\Generator
     */
    static function findByFilterAsGenerator(): \Closure
    {
        $closure = _Zip::__asClosure('findByFilterAsGenerator');
        /** @var \Closure(string|\ZipArchive $source, callable(TYPE_ZIP_STAT_ITEM):bool $predicate, mixed $valueBreak = null): ?\Generator $closure */
        return $closure;
    }

    /**
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @todo tests
     * @throws \InvalidArgumentException
     * @return \Closure(string|\ZipArchive $source, callable(TYPE_ZIP_STAT_ITEM):bool $predicate): ?array
     */
    static function findFirstByCallable(): \Closure
    {
        $closure = _Zip::__asClosure('findFirstByCallable');
        /** @var \Closure(string|\ZipArchive $source, callable(TYPE_ZIP_STAT_ITEM):bool $predicate): ?array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @ext zip
     * @return \Closure(string|\ZipArchive $source, callable(TYPE_ZIP_STAT_ITEM):bool $predicate)
     */
    static function findFirstResourceByCallable(): \Closure
    {
        $closure = _Zip::__asClosure('findFirstResourceByCallable');
        /** @var \Closure(string|\ZipArchive $source, callable(TYPE_ZIP_STAT_ITEM):bool $predicate) $closure */
        return $closure;
    }

    /**
     * @ext zip
     * @todo tests
     * @return \Closure(string|\ZipArchive $source): ?object
     */
    static function getObjFrom(): \Closure
    {
        $closure = _Zip::__asClosure('getObjFrom');
        /** @var \Closure(string|\ZipArchive $source): ?object $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @return \Closure(\ZipArchive $zip, int $idx)
     */
    static function getResourceByIdx(): \Closure
    {
        $closure = _Zip::__asClosure('getResourceByIdx');
        /** @var \Closure(\ZipArchive $zip, int $idx) $closure */
        return $closure;
    }

    /**
     * @ext zip
     * \ZipArchive::open()
     * @see https://www.php.net/manual/en/ziparchive.open.php
     * @return \Closure(string $filename, int $flags = 0): ?\ZipArchive
     */
    static function open(): \Closure
    {
        $closure = _Zip::__asClosure('open');
        /** @var \Closure(string $filename, int $flags = 0): ?\ZipArchive $closure */
        return $closure;
    }

    /**
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @todo tests
     * @link https://php.net/manual/en/ziparchive.statindex.php
     * @throws \InvalidArgumentException
     * @return \Closure(string|\ZipArchive $source): ?array
     */
    static function scan(): \Closure
    {
        $closure = _Zip::__asClosure('scan');
        /** @var \Closure(string|\ZipArchive $source): ?array $closure */
        return $closure;
    }

    /**
     * @psalm-import-type TYPE_ZIP_STAT_ITEM from \TypeZip
     * @todo tests
     * @link https://php.net/manual/en/ziparchive.statindex.php
     * @throws \InvalidArgumentException
     * @ext zip
     * @return \Closure(string|\ZipArchive $pathToFileOrZip): ?\Generator<int,TYPE_ZIP_STAT_ITEM>
     */
    static function scanAsGenerator(): \Closure
    {
        $closure = _Zip::__asClosure('scanAsGenerator');
        /** @var \Closure(string|\ZipArchive $pathToFileOrZip): ?\Generator<int,TYPE_ZIP_STAT_ITEM> $closure */
        return $closure;
    }

}