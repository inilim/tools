<?php

namespace Inilim\Tool;

class Json
{
        /**
 * @author inilim/tools
 */
    static function clearLastError(): void {
        throw new \Exception;
    }

        /**
 * @param mixed $default
 * @return mixed
 */
    static function dataGetFromJson(?string $json, string $dotKey, $default = null) {
        throw new \Exception;
    }

        /**
 * @return mixed
 */
    static function decode(string $v, ?bool $associative = null, int $depth = 512, int $flags = 0) {
        throw new \Exception;
    }

        /**
 * @param \JSON_* $flags
 * @return mixed[]
 * 
 * @throws \RuntimeException
 */
    static function decodeAsArrayOrFail(string $json, int $flags = 0, int $depth = 512): array {
        throw new \Exception;
    }

        /**
 * @param \JSON_* $flags
 * @return list<mixed>
 * 
 * @throws \RuntimeException
 */
    static function decodeAsListOrFail(string $json, int $flags = 0, int $depth = 512): array {
        throw new \Exception;
    }

        /**
 * @param mixed $v
 * @return string|false
 */
    static function encode($v, int $flags = 0, int $depth = 512) {
        throw new \Exception;
    }

        /**
 * @return array{code:int,msg:string}
 */
    static function getLastError(): array {
        throw new \Exception;
    }

        
    static function getLastErrorCode(): int {
        throw new \Exception;
    }

        
    static function getLastErrorMsg(): string {
        throw new \Exception;
    }

        /**
 * @return ?string
 */
    static function getNativeTypeFromJson(?string $v): ?string {
        throw new \Exception;
    }

        /**
 * @return ?string
 */
    static function getTypeFromJson(?string $v): ?string {
        throw new \Exception;
    }

        
    static function hasError(): bool {
        throw new \Exception;
    }

        /**
 * @deprecated use Check::isJson()
 */
    static function isJson(?string $v): bool {
        throw new \Exception;
    }

        /**
 * @deprecated use Check::isJson()
 */
    static function is(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsArrList(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsArrOrObj(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsFloat(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsInteger(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsNativeNumeric(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsNumeric(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsObject(?string $v): bool {
        throw new \Exception;
    }

        
    static function isJsonAsString(?string $v): bool {
        throw new \Exception;
    }

        /**
 * @param mixed $v
 */
    static function isJsonSerializable($v, int $flags = 0, int $depth = 512): bool {
        throw new \Exception;
    }

        /**
 * @author <http://stackoverflow.com/questions/6054033/pretty-printing-json-with-php>
 * @todo tests
 * @param string $json A JSON formatted object definition
 * @return string The nicely formatted JSON definition
 */
    static function prettyPrint(string $json): string {
        throw new \Exception;
    }

        /**
 * the method does not throw exceptions JsonException, instead it returns the default value
 * 
 * @template T
 * @param T $default
 * @return mixed|T
 */
    static function tryDecode(string $v, ?bool $associative = null, int $depth = 512, int $flags = 0, $default = null) {
        throw new \Exception;
    }

        /**
 * @template T of mixed
 * @param T $default
 * @return list<mixed>|T
 */
    static function tryDecodeAsArrList(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * object to array
 * 
 * @template T
 * @param T $default
 * @return array<int|string,mixed>|T
 */
    static function tryDecodeAsArray(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * @template T of mixed
 * @param T $default
 * @return float|T
 */
    static function tryDecodeAsFloat(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * @template T of mixed
 * @param T $default
 * @return int|T
 */
    static function tryDecodeAsInteger(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * @template T of mixed
 * @param T $default
 * @return int|float|numeric-string|T
 */
    static function tryDecodeAsNumeric(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * @template T of mixed
 * @param T $default
 * @return object|T
 */
    static function tryDecodeAsObject(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * @template T of mixed
 * @param T $default
 * @return string|T
 */
    static function tryDecodeAsString(?string $v, $default = null) {
        throw new \Exception;
    }

        /**
 * the method does not throw exceptions JsonException, instead it returns the default value
 * 
 * @template T of mixed
 * @param T $default return default if failed encode
 * @param mixed $v
 * @return string|T
 */
    static function tryEncode($v, int $flags = 0, int $depth = 512, $default = null) {
        throw new \Exception;
    }

    }