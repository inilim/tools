<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\File as _File;

/**
 * Generated typed closure accessors for \Inilim\Tool\File.
 */
final class File
{
    /**
     * @todo tests
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @template TValue of string
     * @template TKey of string|int
     * @return \Closure(TValue|iterable<TKey,TValue> $pathToFile, bool $throw = false, bool $abortIfErr = false)
     */
    static function cacheRead(): \Closure
    {
        $closure = _File::__asClosure('cacheRead');
        /** @var \Closure(TValue|iterable<TKey,TValue> $pathToFile, bool $throw = false, bool $abortIfErr = false) $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @throws \ErrorException
     * @return \Closure(string $pathToFile, mixed $value, ?int $lifetime = null, bool $throw = false): array{result:bool,exception:null|\ErrorException}
     */
    static function cacheSave(): \Closure
    {
        $closure = _File::__asClosure('cacheSave');
        /** @var \Closure(string $pathToFile, mixed $value, ?int $lifetime = null, bool $throw = false): array{result:bool,exception:null|\ErrorException} $closure */
        return $closure;
    }

    /**
     * @author Laravel
     * Delete the file at a given path.
     * @return \Closure($paths): bool
     */
    static function delete(): \Closure
    {
        $closure = _File::__asClosure('delete');
        /** @var \Closure($paths): bool $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author Inilim
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $filename, mixed $data, int $flags = 0, bool $throw = false, int $mode = 0755, null|resource|array $context = null, null|array $contextParams = null): array{result:-1,exception:TYPE_EXCEPTION_ITERATOR}|array{result:int<0,max>,exception:null}
     */
    static function ensurePut(): \Closure
    {
        $closure = _File::__asClosure('ensurePut');
        /** @var \Closure(string $filename, mixed $data, int $flags = 0, bool $throw = false, int $mode = 0755, null|resource|array $context = null, null|array $contextParams = null): array{result:-1,exception:TYPE_EXCEPTION_ITERATOR}|array{result:int<0,max>,exception:null} $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author Inilim
     * analog function "file_get_contents"
     * @see https://www.php.net/manual/ru/function.file-get-contents.php
     * 
     * 
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @psalm-import-type Return_get from \TypeFile
     * 
     * 
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $pathToFile, int $offset = 0, ?int $length = null, bool $useIncludePath = false, bool $throw = false, null|resource|array $context = null, ?array $contextParams = null): Return_get
     */
    static function get(): \Closure
    {
        $closure = _File::__asClosure('get');
        /** @var \Closure(string $pathToFile, int $offset = 0, ?int $length = null, bool $useIncludePath = false, bool $throw = false, null|resource|array $context = null, ?array $contextParams = null): Return_get $closure */
        return $closure;
    }

    /**
     * Get the returned value of a file.
     * 
     * @throws \Exception
     * @return \Closure(string[] $pathToFiles, mixed[] $data = [], bool $once = false): array<string,mixed>
     */
    static function getBulkRequire(): \Closure
    {
        $closure = _File::__asClosure('getBulkRequire');
        /** @var \Closure(string[] $pathToFiles, mixed[] $data = [], bool $once = false): array<string,mixed> $closure */
        return $closure;
    }

    /**
     * Get the returned value of a file.
     * 
     * @throws \Exception
     * @return \Closure(string $pathToFile, mixed[] $data = [], bool $once = false): mixed
     */
    static function getRequire(): \Closure
    {
        $closure = _File::__asClosure('getRequire');
        /** @var \Closure(string $pathToFile, mixed[] $data = [], bool $once = false): mixed $closure */
        return $closure;
    }

    /**
     * Get the returned value of a file.
     * 
     * @throws \Exception
     * @return \Closure(string $pathToFile, mixed[] $data = []): mixed
     */
    static function getRequireOnce(): \Closure
    {
        $closure = _File::__asClosure('getRequireOnce');
        /** @var \Closure(string $pathToFile, mixed[] $data = []): mixed $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author Inilim
     * analog function "file_get_contents"
     * @see https://www.php.net/manual/ru/function.file-get-contents.php
     * 
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @psalm-import-type Return_get from \TypeFile
     * 
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(array{pathToFile:string,offset?:int,lenght?:int,useIncludePath?:bool,throw?:bool,context?:resource|array,contextParams?:array} $params): Return_get
     */
    static function getViaArray(): \Closure
    {
        $closure = _File::__asClosure('getViaArray');
        /** @var \Closure(array{pathToFile:string,offset?:int,lenght?:int,useIncludePath?:bool,throw?:bool,context?:resource|array,contextParams?:array} $params): Return_get $closure */
        return $closure;
    }

    /**
     * Determine if two files are the same by comparing their hashes.
     * @return \Closure(string $firstFile, string $secondFile): ?bool
     */
    static function hasSameHash(): \Closure
    {
        $closure = _File::__asClosure('hasSameHash');
        /** @var \Closure(string $firstFile, string $secondFile): ?bool $closure */
        return $closure;
    }

    /**
     * Get the contents of a file as decoded JSON.
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @throws \JsonException
     * @return \Closure(string $pathToFile, int $flags = 0, bool $lock = false, bool $throw = false, mixed $default = null): mixed
     */
    static function json(): \Closure
    {
        $closure = _File::__asClosure('json');
        /** @var \Closure(string $pathToFile, int $flags = 0, bool $lock = false, bool $throw = false, mixed $default = null): mixed $closure */
        return $closure;
    }

    /**
     * Get the contents of a file as decoded JSON.
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @throws \JsonException
     * @return \Closure(array{pathToFile:string,flags?:int,lock?:bool,throw?:bool,default?:mixed} $params): mixed
     */
    static function jsonViaArray(): \Closure
    {
        $closure = _File::__asClosure('jsonViaArray');
        /** @var \Closure(array{pathToFile:string,flags?:int,lock?:bool,throw?:bool,default?:mixed} $params): mixed $closure */
        return $closure;
    }

    /**
     * @deprecated use lines_v2()
     * Get the contents of a file one line at a time.
     * @throws \InvalidArgumentException
     * @return \Closure(string $pathToFile): \Closure():\Generator<string>
     */
    static function lines(): \Closure
    {
        $closure = _File::__asClosure('lines');
        /** @var \Closure(string $pathToFile): \Closure():\Generator<string> $closure */
        return $closure;
    }

    /**
     * Get the contents of a file one line at a time.
     * @throws \InvalidArgumentException
     * @return \Closure(string $pathToFile, int $startLine = 0): \Generator<int,string>
     */
    static function lines_v2(): \Closure
    {
        $closure = _File::__asClosure('lines_v2');
        /** @var \Closure(string $pathToFile, int $startLine = 0): \Generator<int,string> $closure */
        return $closure;
    }

    /**
     * Closes an open file pointer
     * @link https://php.net/manual/en/function.fclose.php
     * @return \Closure($stream): bool
     */
    static function phpfclose(): \Closure
    {
        $closure = _File::__asClosure('phpfclose');
        /** @var \Closure($stream): bool $closure */
        return $closure;
    }

    /**
     * Opens file or URL
     * @link https://php.net/manual/en/function.fopen.php
     * @return \Closure(string $filename, string $mode, bool $use_include_path = false, ?resource $context = null)
     */
    static function phpfopen(): \Closure
    {
        $closure = _File::__asClosure('phpfopen');
        /** @var \Closure(string $filename, string $mode, bool $use_include_path = false, ?resource $context = null) $closure */
        return $closure;
    }

    /**
     * Binary-safe file read
     * @link https://php.net/manual/en/function.fread.php
     * @return \Closure(resource $stream, int $length)
     */
    static function phpfread(): \Closure
    {
        $closure = _File::__asClosure('phpfread');
        /** @var \Closure(resource $stream, int $length) $closure */
        return $closure;
    }

    /**
     * Seeks on a file pointer
     * @link https://php.net/manual/en/function.fseek.php
     * @return \Closure($stream, int $offset, int $whence = \SEEK_SET): int
     */
    static function phpfseek(): \Closure
    {
        $closure = _File::__asClosure('phpfseek');
        /** @var \Closure($stream, int $offset, int $whence = \SEEK_SET): int $closure */
        return $closure;
    }

    /**
     * Returns the current position of the file read/write pointer
     * @link https://php.net/manual/en/function.ftell.php
     * @return \Closure(resource $stream)
     */
    static function phpftell(): \Closure
    {
        $closure = _File::__asClosure('phpftell');
        /** @var \Closure(resource $stream) $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author Inilim
     * analog function "file_put_contents"
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @see https://www.php.net/manual/ru/function.file-put-contents.php
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $filename, mixed $data, int $flags = 0, bool $throw = false, null|resource|array $context = null, null|array $contextParams = null): array{result:int<0,max>,exception:null}|array{result:-1,exception:TYPE_EXCEPTION_ITERATOR}
     */
    static function put(): \Closure
    {
        $closure = _File::__asClosure('put');
        /** @var \Closure(string $filename, mixed $data, int $flags = 0, bool $throw = false, null|resource|array $context = null, null|array $contextParams = null): array{result:int<0,max>,exception:null}|array{result:-1,exception:TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author Inilim
     * analog function "file_put_contents"
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @see https://www.php.net/manual/ru/function.file-put-contents.php
     * 
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(array{filename:string,data:mixed,flags?:int,context?:resource,contextParams?:array,throw?:bool} $params): array{result:int<0,max>,exception:null}|array{result:-1,exception:TYPE_EXCEPTION_ITERATOR}
     */
    static function putViaArray(): \Closure
    {
        $closure = _File::__asClosure('putViaArray');
        /** @var \Closure(array{filename:string,data:mixed,flags?:int,context?:resource,contextParams?:array,throw?:bool} $params): array{result:int<0,max>,exception:null}|array{result:-1,exception:TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * Get contents of a file with shared access.
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $pathToFile, bool $throw = false): array{result:string,exception:null}|array{result:null,exception:TYPE_EXCEPTION_ITERATOR}
     */
    static function sharedGet(): \Closure
    {
        $closure = _File::__asClosure('sharedGet');
        /** @var \Closure(string $pathToFile, bool $throw = false): array{result:string,exception:null}|array{result:null,exception:TYPE_EXCEPTION_ITERATOR} $closure */
        return $closure;
    }

    /**
     * Get the file size of a given file.
     * @return \Closure(string $pathToFile): int
     */
    static function size(): \Closure
    {
        $closure = _File::__asClosure('size');
        /** @var \Closure(string $pathToFile): int $closure */
        return $closure;
    }

    /**
     * @author laravel from Number::fileSize
     * Convert the given number to its file size equivalent.
     * 
     * @throws \Exception
     * @throws \InvalidArgumentException
     * 
     * @ext intl
     * @return \Closure($bytes, int $precision = 0, ?int $maxPrecision = null): string
     */
    static function sizeConvert(): \Closure
    {
        $closure = _File::__asClosure('sizeConvert');
        /** @var \Closure($bytes, int $precision = 0, ?int $maxPrecision = null): string $closure */
        return $closure;
    }

    /**
     * @todo tests rename
     * @deprecated use toCharsGenerator_v2()
     * @ext mbstring
     * @author Inilim
     * @throws \InvalidArgumentException
     * @throws \Exception
     * @return \Closure(string $pathToFile, int $chunk = 1): \Generator<array{iter:int,posFrom:int,posTo:int},string>
     */
    static function toCharsGenerator(): \Closure
    {
        $closure = _File::__asClosure('toCharsGenerator');
        /** @var \Closure(string $pathToFile, int $chunk = 1): \Generator<array{iter:int,posFrom:int,posTo:int},string> $closure */
        return $closure;
    }

    /**
     * @todo rename / убрать зависимость mbstring
     * @ext mbstring
     * @author Inilim
     * @throws \InvalidArgumentException
     * @throws \Exception
     * @return \Closure(string $pathToFile, int $chunk = 1): \Closure():\Generator<array{iter:int,posFrom:int,posTo:int},string>
     */
    static function toCharsGenerator_v2(): \Closure
    {
        $closure = _File::__asClosure('toCharsGenerator_v2');
        /** @var \Closure(string $pathToFile, int $chunk = 1): \Closure():\Generator<array{iter:int,posFrom:int,posTo:int},string> $closure */
        return $closure;
    }

    /**
     * Get the contents of a file as serialize.
     * @todo tests
     * @author inilim
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(string $pathToFile, array $options = [], bool $lock = false, bool $throw = false, mixed $default = null): mixed
     */
    static function unserialize(): \Closure
    {
        $closure = _File::__asClosure('unserialize');
        /** @var \Closure(string $pathToFile, array $options = [], bool $lock = false, bool $throw = false, mixed $default = null): mixed $closure */
        return $closure;
    }

    /**
     * Get the contents of a file as serialize.
     * @todo tests
     * @author inilim
     * @psalm-import-type TYPE_EXCEPTION_ITERATOR from \TypeFile
     * @throws TYPE_EXCEPTION_ITERATOR
     * @return \Closure(array{pathToFile:string,options?:int,lock?:bool,throw?:bool,default?:mixed} $params): mixed
     */
    static function unserializeAsArray(): \Closure
    {
        $closure = _File::__asClosure('unserializeAsArray');
        /** @var \Closure(array{pathToFile:string,options?:int,lock?:bool,throw?:bool,default?:mixed} $params): mixed $closure */
        return $closure;
    }

}