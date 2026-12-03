<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\FS as _FS;

/**
 * Generated typed closure accessors for \Inilim\Tool\FS.
 */
final class FS
{
    /**
     * Get or set UNIX mode of a file or directory.
     * @return \Closure(string $path, ?int $mode = null)
     */
    static function chmod(): \Closure
    {
        $closure = _FS::__asClosure('chmod');
        /** @var \Closure(string $path, ?int $mode = null) $closure */
        return $closure;
    }

    /**
     * @deprecated use ensureDirExists_v2()
     * 
     * Ensure a directory exists.
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $path, bool $throw = false, int $mode = 0755, bool $recursive = true, null|resource|array $context = null, ?array $contextParams = null): array{result:?bool,exception:?TYPE_EXCEPTION_ITERATOR}
     */
    static function ensureDirExists(): \Closure
    {
        $closure = _FS::__asClosure('ensureDirExists');
        /** @var \Closure(string $path, bool $throw = false, int $mode = 0755, bool $recursive = true, null|resource|array $context = null, ?array $contextParams = null): array{result:?bool,exception:?TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * Ensure a directory exists.
     * @todo tests
     * @author Inilim
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $directory, int $permissions = 0755, bool $recursive = true, null|resource|array $context = null, ?array $contextParams = null, bool $throw = false): array{result:?bool,exception:?TYPE_EXCEPTION_ITERATOR}
     */
    static function ensureDirExists_v2(): \Closure
    {
        $closure = _FS::__asClosure('ensureDirExists_v2');
        /** @var \Closure(string $directory, int $permissions = 0755, bool $recursive = true, null|resource|array $context = null, ?array $contextParams = null, bool $throw = false): array{result:?bool,exception:?TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * @link https://php.net/manual/en/function.file-exists.php
     * @return \Closure(string $filename): bool
     */
    static function exists(): \Closure
    {
        $closure = _FS::__asClosure('exists');
        /** @var \Closure(string $filename): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use exists()
     * @return \Closure(string $filename): bool
     */
    static function fileExists(): \Closure
    {
        $closure = _FS::__asClosure('fileExists');
        /** @var \Closure(string $filename): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $filename): ?string
     */
    static function fileModeOctal(): \Closure
    {
        $closure = _FS::__asClosure('fileModeOctal');
        /** @var \Closure(string $filename): ?string $closure */
        return $closure;
    }

    /**
     * @link https://php.net/manual/en/function.fileperms.php
     * @return \Closure(string $filename): ?int
     */
    static function filePerms(): \Closure
    {
        $closure = _FS::__asClosure('filePerms');
        /** @var \Closure(string $filename): ?int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @see https://www.php.net/manual/ru/function.fstat.php
     * @return \Closure($stream): ?array
     */
    static function fstat(): \Closure
    {
        $closure = _FS::__asClosure('fstat');
        /** @var \Closure($stream): ?array $closure */
        return $closure;
    }

    /**
     * Gigabytes to Bytes
     * @return \Closure(int $gb): int
     */
    static function gbToBytes(): \Closure
    {
        $closure = _FS::__asClosure('gbToBytes');
        /** @var \Closure(int $gb): int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @link https://php.net/manual/en/function.fileinode.php
     * 
     * Gets file inode
     * @return \Closure(string $filename): ?int
     */
    static function inode(): \Closure
    {
        $closure = _FS::__asClosure('inode');
        /** @var \Closure(string $filename): ?int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $filename): bool
     */
    static function isDir(): \Closure
    {
        $closure = _FS::__asClosure('isDir');
        /** @var \Closure(string $filename): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $filename): bool
     */
    static function isFile(): \Closure
    {
        $closure = _FS::__asClosure('isFile');
        /** @var \Closure(string $filename): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template T of string
     * @return \Closure(T|T[] $filenames): array
     */
    static function isFile_m2(): \Closure
    {
        $closure = _FS::__asClosure('isFile_m2');
        /** @var \Closure(T|T[] $filenames): array $closure */
        return $closure;
    }

    /**
     * Kilobytes to Bytes
     * @return \Closure(int $kb): int
     */
    static function kbToBytes(): \Closure
    {
        $closure = _FS::__asClosure('kbToBytes');
        /** @var \Closure(int $kb): int $closure */
        return $closure;
    }

    /**
     * Gets file modification time | filemtime()
     * @author inilim
     * @link https://php.net/manual/en/function.filemtime.php
     * @return \Closure(string $filename): int
     */
    static function mTime(): \Closure
    {
        $closure = _FS::__asClosure('mTime');
        /** @var \Closure(string $filename): int $closure */
        return $closure;
    }

    /**
     * @deprecated use makeDir_v2
     * 
     * Create a directory.
     * @todo tests
     * @author Inilim
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $path, bool $throw = false, int $mode = 0755, bool $recursive = false, bool $force = false, null|resource|array $context = null, ?array $contextParams = null): array{result:bool,exception:null}|array{result:null,exception:TYPE_EXCEPTION_ITERATOR}
     */
    static function makeDir(): \Closure
    {
        $closure = _FS::__asClosure('makeDir');
        /** @var \Closure(string $path, bool $throw = false, int $mode = 0755, bool $recursive = false, bool $force = false, null|resource|array $context = null, ?array $contextParams = null): array{result:bool,exception:null}|array{result:null,exception:TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * Create a directory.
     * @todo tests
     * @author Inilim
     * 
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(array{path:string,mode?:int,recursive?:bool,force?:bool,throw?:bool,context?:resource|array,contextParams?:array} $params): array{result:?bool,exception:?TYPE_EXCEPTION_ITERATOR}
     */
    static function makeDirViaArray(): \Closure
    {
        $closure = _FS::__asClosure('makeDirViaArray');
        /** @var \Closure(array{path:string,mode?:int,recursive?:bool,force?:bool,throw?:bool,context?:resource|array,contextParams?:array} $params): array{result:?bool,exception:?TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * Create a directory.
     * @todo tests
     * @author Inilim
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $directory, int $permissions = 0755, bool $recursive = false, null|resource|array $context = null, ?array $contextParams = null, bool $force = false, bool $throw = false): array{result:bool,exception:null}|array{result:null,exception:TYPE_EXCEPTION_ITERATOR}
     */
    static function makeDir_v2(): \Closure
    {
        $closure = _FS::__asClosure('makeDir_v2');
        /** @var \Closure(string $directory, int $permissions = 0755, bool $recursive = false, null|resource|array $context = null, ?array $contextParams = null, bool $force = false, bool $throw = false): array{result:bool,exception:null}|array{result:null,exception:TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * Megabytes to Bytes
     * @return \Closure(int $mb): int
     */
    static function mbToBytes(): \Closure
    {
        $closure = _FS::__asClosure('mbToBytes');
        /** @var \Closure(int $mb): int $closure */
        return $closure;
    }

    /**
     * Determine if a file or directory is missing.
     * @return \Closure(string $path): bool
     */
    static function missing(): \Closure
    {
        $closure = _FS::__asClosure('missing');
        /** @var \Closure(string $path): bool $closure */
        return $closure;
    }

    /**
     * Move a file to a new location.
     * @return \Closure(string $path, string $target): bool
     */
    static function move(): \Closure
    {
        $closure = _FS::__asClosure('move');
        /** @var \Closure(string $path, string $target): bool $closure */
        return $closure;
    }

    /**
     * @link https://php.net/manual/en/function.glob.php
     * @return \Closure(string $pattern, \GLOB_* $flags = 0): ?array
     */
    static function phpGlob(): \Closure
    {
        $closure = _FS::__asClosure('phpGlob');
        /** @var \Closure(string $pattern, \GLOB_* $flags = 0): ?array $closure */
        return $closure;
    }

    /**
     * @link https://php.net/manual/en/function.rmdir.php
     * @return \Closure(string $directory, $context = null): bool
     */
    static function phprmdir(): \Closure
    {
        $closure = _FS::__asClosure('phprmdir');
        /** @var \Closure(string $directory, $context = null): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @see https://www.php.net/manual/ru/function.stat.php
     * @return \Closure(string $filename): ?array
     */
    static function stat(): \Closure
    {
        $closure = _FS::__asClosure('stat');
        /** @var \Closure(string $filename): ?array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $filename, $context = null): bool
     */
    static function unlink(): \Closure
    {
        $closure = _FS::__asClosure('unlink');
        /** @var \Closure(string $filename, $context = null): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template T as string
     * @return \Closure(T[] $filenames): array
     */
    static function unlink_m2(): \Closure
    {
        $closure = _FS::__asClosure('unlink_m2');
        /** @var \Closure(T[] $filenames): array $closure */
        return $closure;
    }

}