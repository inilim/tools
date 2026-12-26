<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Json as _Json;

/**
 * Generated typed closure accessors for \Inilim\Tool\Json.
 */
final class Json
{
    /**
     * @author inilim/tools
     * @return \Closure(): void
     */
    static function clearLastError(): \Closure
    {
        $closure = _Json::__asClosure('clearLastError');
        /** @var \Closure(): void $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $json, string $dotKey, mixed $default = null)
     */
    static function dataGetFromJson(): \Closure
    {
        $closure = _Json::__asClosure('dataGetFromJson');
        /** @var \Closure(?string $json, string $dotKey, mixed $default = null) $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $v, ?bool $associative = null, int $depth = 512, int $flags = 0)
     */
    static function decode(): \Closure
    {
        $closure = _Json::__asClosure('decode');
        /** @var \Closure(string $v, ?bool $associative = null, int $depth = 512, int $flags = 0) $closure */
        return $closure;
    }

    /**
     * @throws \RuntimeException
     * @return \Closure(string $json, \JSON_* $flags = 0, int $depth = 512): array
     */
    static function decodeAsArrayOrFail(): \Closure
    {
        $closure = _Json::__asClosure('decodeAsArrayOrFail');
        /** @var \Closure(string $json, \JSON_* $flags = 0, int $depth = 512): array $closure */
        return $closure;
    }

    /**
     * @throws \RuntimeException
     * @return \Closure(string $json, \JSON_* $flags = 0, int $depth = 512): array
     */
    static function decodeAsListOrFail(): \Closure
    {
        $closure = _Json::__asClosure('decodeAsListOrFail');
        /** @var \Closure(string $json, \JSON_* $flags = 0, int $depth = 512): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(mixed $v, int $flags = 0, int $depth = 512)
     */
    static function encode(): \Closure
    {
        $closure = _Json::__asClosure('encode');
        /** @var \Closure(mixed $v, int $flags = 0, int $depth = 512) $closure */
        return $closure;
    }

    /**
     * @return \Closure(): array
     */
    static function getLastError(): \Closure
    {
        $closure = _Json::__asClosure('getLastError');
        /** @var \Closure(): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(): int
     */
    static function getLastErrorCode(): \Closure
    {
        $closure = _Json::__asClosure('getLastErrorCode');
        /** @var \Closure(): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(): string
     */
    static function getLastErrorMsg(): \Closure
    {
        $closure = _Json::__asClosure('getLastErrorMsg');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): ?string
     */
    static function getNativeTypeFromJson(): \Closure
    {
        $closure = _Json::__asClosure('getNativeTypeFromJson');
        /** @var \Closure(?string $v): ?string $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): ?string
     */
    static function getTypeFromJson(): \Closure
    {
        $closure = _Json::__asClosure('getTypeFromJson');
        /** @var \Closure(?string $v): ?string $closure */
        return $closure;
    }

    /**
     * @return \Closure(): bool
     */
    static function hasError(): \Closure
    {
        $closure = _Json::__asClosure('hasError');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use Check::isJson()
     * @return \Closure(?string $v): bool
     */
    static function isJson(): \Closure
    {
        $closure = _Json::__asClosure('isJson');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsArrList(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsArrList');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsArrOrObj(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsArrOrObj');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsFloat(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsFloat');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsInteger(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsInteger');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsNativeNumeric(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsNativeNumeric');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsNumeric(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsNumeric');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsObject(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsObject');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(?string $v): bool
     */
    static function isJsonAsString(): \Closure
    {
        $closure = _Json::__asClosure('isJsonAsString');
        /** @var \Closure(?string $v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($v, int $flags = 0, int $depth = 512): bool
     */
    static function isJsonSerializable(): \Closure
    {
        $closure = _Json::__asClosure('isJsonSerializable');
        /** @var \Closure($v, int $flags = 0, int $depth = 512): bool $closure */
        return $closure;
    }

    /**
     * @author <http://stackoverflow.com/questions/6054033/pretty-printing-json-with-php>
     * @todo tests
     * @return \Closure(string $json): string
     */
    static function prettyPrint(): \Closure
    {
        $closure = _Json::__asClosure('prettyPrint');
        /** @var \Closure(string $json): string $closure */
        return $closure;
    }

    /**
     * the method does not throw exceptions JsonException, instead it returns the default value
     * @template T
     * @return \Closure(string $v, ?bool $associative = null, int $depth = 512, int $flags = 0, T $default = null)
     */
    static function tryDecode(): \Closure
    {
        $closure = _Json::__asClosure('tryDecode');
        /** @var \Closure(string $v, ?bool $associative = null, int $depth = 512, int $flags = 0, T $default = null) $closure */
        return $closure;
    }

    /**
     * @template T of mixed
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsArrList(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsArrList');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * object to array
     * @template T
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsArray(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsArray');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * @template T of mixed
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsFloat(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsFloat');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * @template T of mixed
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsInteger(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsInteger');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * @template T of mixed
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsNumeric(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsNumeric');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * @template T of mixed
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsObject(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsObject');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * @template T of mixed
     * @return \Closure(?string $v, T $default = null)
     */
    static function tryDecodeAsString(): \Closure
    {
        $closure = _Json::__asClosure('tryDecodeAsString');
        /** @var \Closure(?string $v, T $default = null) $closure */
        return $closure;
    }

    /**
     * the method does not throw exceptions JsonException, instead it returns the default value
     * @template T of mixed
     * @return \Closure(mixed $v, int $flags = 0, int $depth = 512, T $default = null)
     */
    static function tryEncode(): \Closure
    {
        $closure = _Json::__asClosure('tryEncode');
        /** @var \Closure(mixed $v, int $flags = 0, int $depth = 512, T $default = null) $closure */
        return $closure;
    }

}