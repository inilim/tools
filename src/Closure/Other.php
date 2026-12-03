<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Other as _Other;

/**
 * Generated typed closure accessors for \Inilim\Tool\Other.
 */
final class Other
{
    /**
     * @author inilim
     * @template TValue og mixed
     * @template TArray of array<int|string,TValue>
     * @return \Closure(TArray $array): array
     */
    static function _refDots(): \Closure
    {
        $closure = _Other::__asClosure('_refDots');
        /** @var \Closure(TArray $array): array $closure */
        return $closure;
    }

    /**
     * @author https://github.com/shipfastlabs/agent-detector/
     * @author inilim
     * 
     * @ext mbstring
     * @return \Closure(): array
     */
    static function agentDetector(): \Closure
    {
        $closure = _Other::__asClosure('agentDetector');
        /** @var \Closure(): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(int $limit = 0, int $reset = 0, int $flags = \DEBUG_BACKTRACE_IGNORE_ARGS, bool $reverse = true)
     */
    static function backtrace(): \Closure
    {
        $closure = _Other::__asClosure('backtrace');
        /** @var \Closure(int $limit = 0, int $reset = 0, int $flags = \DEBUG_BACKTRACE_IGNORE_ARGS, bool $reverse = true) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template R
     * @template A
     * @return \Closure(object $object, \Closure(A):R $callback, A ...$args)
     */
    static function bindAndCall(): \Closure
    {
        $closure = _Other::__asClosure('bindAndCall');
        /** @var \Closure(object $object, \Closure(A):R $callback, A ...$args) $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $class, bool $rechecking = false, bool $autoload = true): bool
     */
    static function classPhp(): \Closure
    {
        $closure = _Other::__asClosure('classPhp');
        /** @var \Closure(string $class, bool $rechecking = false, bool $autoload = true): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \Closure
     * @return \Closure(T $cls): ?\Closure
     */
    static function clearClosure(): \Closure
    {
        $closure = _Other::__asClosure('clearClosure');
        /** @var \Closure(T $cls): ?\Closure $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $hex): int
     */
    static function colorHexToAnsi(): \Closure
    {
        $closure = _Other::__asClosure('colorHexToAnsi');
        /** @var \Closure(string $hex): int $closure */
        return $closure;
    }

    /**
     * @author google/ai
     * @todo add assert len $hex 3 or 6
     * @return \Closure(string $hex): array
     */
    static function colorHexToRgb(): \Closure
    {
        $closure = _Other::__asClosure('colorHexToRgb');
        /** @var \Closure(string $hex): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $red, int $green, int $blue, bool $withGrid = false): string
     */
    static function colorRgbToHex(): \Closure
    {
        $closure = _Other::__asClosure('colorRgbToHex');
        /** @var \Closure(int $red, int $green, int $blue, bool $withGrid = false): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $text, string $colorHexText, string|null $colorHexBackground = null, ?string $style = null): string
     */
    static function colorStrCli(): \Closure
    {
        $closure = _Other::__asClosure('colorStrCli');
        /** @var \Closure(string $text, string $colorHexText, string|null $colorHexBackground = null, ?string $style = null): string $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * Compares two values in the same way that PHP does. Recognizes operators: >, >=, <, <=, =, ==, ===, !=, !==, <>
     * @return \Closure(mixed $left, string $operator, $right): bool
     */
    static function compareViaOperator(): \Closure
    {
        $closure = _Other::__asClosure('compareViaOperator');
        /** @var \Closure(mixed $left, string $operator, $right): bool $closure */
        return $closure;
    }

    /**
     * Data from \Composer\InstalledVersions::getInstalledPackages()
     * @author inilim
     * @todo tests
     * @return \Closure(): ?array
     */
    static function composerInstalledPackages(): \Closure
    {
        $closure = _Other::__asClosure('composerInstalledPackages');
        /** @var \Closure(): ?array $closure */
        return $closure;
    }

    /**
     * Data from \Composer\InstalledVersions::getRootPackage()
     * @author inilim
     * @todo tests
     * @return \Closure(): ?array
     */
    static function composerRootPackage(): \Closure
    {
        $closure = _Other::__asClosure('composerRootPackage');
        /** @var \Closure(): ?array $closure */
        return $closure;
    }

    /**
     * @author guzzle/guzzle
     * 
     * Returns the default cacert bundle for the current system.
     * 
     * First, the openssl.cafile and curl.cainfo php.ini settings are checked.
     * If those settings are not configured, then the common locations for
     * bundles found on Red Hat, CentOS, Fedora, Ubuntu, Debian, FreeBSD, OS X
     * and Windows are checked. If any of these file locations are found on
     * disk, they will be utilized.
     * 
     * Note: the result of this function is cached for subsequent calls.
     * 
     * @throws \Exception if no bundle can be found.
     * 
     * INFO defaultCaBundle will be removed in guzzlehttp/guzzle:8.0. This method is not needed in PHP 5.6+.
     * @return \Closure(): string
     */
    static function defaultCaBundle(): \Closure
    {
        $closure = _Other::__asClosure('defaultCaBundle');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * is not php function \error_clear_last()
     * @return \Closure(): void
     */
    static function errorClearLast(): \Closure
    {
        $closure = _Other::__asClosure('errorClearLast');
        /** @var \Closure(): void $closure */
        return $closure;
    }

    /**
     * @author inilim
     * is not php function \error_get_last()
     * @return \Closure(): ?array
     */
    static function errorGetLast(): \Closure
    {
        $closure = _Other::__asClosure('errorGetLast');
        /** @var \Closure(): ?array $closure */
        return $closure;
    }

    /**
     * @api
     * @author https://github.com/thesis-php/exceptionally
     * 
     * @throws \ErrorException
     * @template T
     * @return \Closure(callable(): (T|false) $function, int $errorLevels = \E_ALL & ~\E_DEPRECATED & ~\E_USER_DEPRECATED): T
     */
    static function exceptionally(): \Closure
    {
        $closure = _Other::__asClosure('exceptionally');
        /** @var \Closure(callable(): (T|false) $function, int $errorLevels = \E_ALL & ~\E_DEPRECATED & ~\E_USER_DEPRECATED): T $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $ext, bool $rechecking = false): bool
     */
    static function extPhp(): \Closure
    {
        $closure = _Other::__asClosure('extPhp');
        /** @var \Closure(string $ext, bool $rechecking = false): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $function, bool $rechecking = false): bool
     */
    static function funcPhp(): \Closure
    {
        $closure = _Other::__asClosure('funcPhp');
        /** @var \Closure(string $function, bool $rechecking = false): bool $closure */
        return $closure;
    }

    /**
     * @tests tests/Method/Other/getCallableThisTest.php
     * @author inilim
     * @return \Closure(callable $callable): ?object
     */
    static function getCallableThis(): \Closure
    {
        $closure = _Other::__asClosure('getCallableThis');
        /** @var \Closure(callable $callable): ?object $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\Closure $cls): ?string
     */
    static function getClosureScopeClass(): \Closure
    {
        $closure = _Other::__asClosure('getClosureScopeClass');
        /** @var \Closure(\Closure $cls): ?string $closure */
        return $closure;
    }

    /**
     * @author Internet
     * @return \Closure()
     */
    static function getErrorHandler(): \Closure
    {
        $closure = _Other::__asClosure('getErrorHandler');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of \Throwable
     * @return \Closure(T $e, bool $traceAsArray = false, bool $dots = false): array
     */
    static function getExceptionDetails(): \Closure
    {
        $closure = _Other::__asClosure('getExceptionDetails');
        /** @var \Closure(T $e, bool $traceAsArray = false, bool $dots = false): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure($resource): ?string
     */
    static function getPathFromResource(): \Closure
    {
        $closure = _Other::__asClosure('getPathFromResource');
        /** @var \Closure($resource): ?string $closure */
        return $closure;
    }

    /**
     * @return \Closure(resource $value): int
     */
    static function getSizeResource(): \Closure
    {
        $closure = _Other::__asClosure('getSizeResource');
        /** @var \Closure(resource $value): int $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @see https://php.net/manual/en/function.gettype.php
     * @return \Closure(mixed $v, bool $trueFalseAsSeparateType = false): string
     */
    static function getType(): \Closure
    {
        $closure = _Other::__asClosure('getType');
        /** @var \Closure(mixed $v, bool $trueFalseAsSeparateType = false): string $closure */
        return $closure;
    }

    /**
     * @todo to check
     * @author Inilim
     * @return \Closure(object $obj, ...$classes): bool
     */
    static function instanceOfAll(): \Closure
    {
        $closure = _Other::__asClosure('instanceOfAll');
        /** @var \Closure(object $obj, ...$classes): bool $closure */
        return $closure;
    }

    /**
     * @todo to check
     * @author Inilim
     * @return \Closure(object $obj, array $classes): bool
     */
    static function instanceOfAllArray(): \Closure
    {
        $closure = _Other::__asClosure('instanceOfAllArray');
        /** @var \Closure(object $obj, array $classes): bool $closure */
        return $closure;
    }

    /**
     * @todo to check
     * @author Inilim
     * @return \Closure(object $obj, ...$classes): bool
     */
    static function instanceOfAny(): \Closure
    {
        $closure = _Other::__asClosure('instanceOfAny');
        /** @var \Closure(object $obj, ...$classes): bool $closure */
        return $closure;
    }

    /**
     * @todo to check
     * @author Inilim
     * @return \Closure(object $obj, array $classes): bool
     */
    static function instanceOfAnyArray(): \Closure
    {
        $closure = _Other::__asClosure('instanceOfAnyArray');
        /** @var \Closure(object $obj, array $classes): bool $closure */
        return $closure;
    }

    /**
     * @todo to check
     * @author Inilim
     * @return \Closure($v): bool
     */
    static function isEnum(): \Closure
    {
        $closure = _Other::__asClosure('isEnum');
        /** @var \Closure($v): bool $closure */
        return $closure;
    }

    /**
     * [EN] the function checks whether the library is in the cloning state.
     * [RU] функция проверяет, на�
     * одится ли библиотека в состоянии клонирования.
     * @author inilim
     * @todo tests
     * @return \Closure(): bool
     */
    static function itLibClone(): \Closure
    {
        $closure = _Other::__asClosure('itLibClone');
        /** @var \Closure(): bool $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(callable $condition, int $maxIterations = 5, ?callable $onBreak = null): void
     */
    static function iterateWhile(): \Closure
    {
        $closure = _Other::__asClosure('iterateWhile');
        /** @var \Closure(callable $condition, int $maxIterations = 5, ?callable $onBreak = null): void $closure */
        return $closure;
    }

    /**
     * @author inilim
     * as iterator_to_array, but, without forming an array
     * @return \Closure(\Traversable $iterator): void
     */
    static function iteratorToDevNull(): \Closure
    {
        $closure = _Other::__asClosure('iteratorToDevNull');
        /** @var \Closure(\Traversable $iterator): void $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template T of object
     * @return \Closure(T|class-string<T> $scope, string $method, mixed[] $args = [])
     */
    static function methodFromScope(): \Closure
    {
        $closure = _Other::__asClosure('methodFromScope');
        /** @var \Closure(T|class-string<T> $scope, string $method, mixed[] $args = []) $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(int $curPage, int $limitOnePage, int $countRecords): array
     */
    static function pagination(): \Closure
    {
        $closure = _Other::__asClosure('pagination');
        /** @var \Closure(int $curPage, int $limitOnePage, int $countRecords): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @return \Closure(int $flags = \INFO_ALL): ?string
     */
    static function phpInfo(): \Closure
    {
        $closure = _Other::__asClosure('phpInfo');
        /** @var \Closure(int $flags = \INFO_ALL): ?string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @return \Closure(int $flags = \INFO_ALL, bool $fresh = false): ?string
     */
    static function phpInfoCache(): \Closure
    {
        $closure = _Other::__asClosure('phpInfoCache');
        /** @var \Closure(int $flags = \INFO_ALL, bool $fresh = false): ?string $closure */
        return $closure;
    }

    /**
     * php://input
     * @author Inilim
     * @return \Closure(): string
     */
    static function phpInput(): \Closure
    {
        $closure = _Other::__asClosure('phpInput');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * Возвращает отпечаток текущего PHP-рантайма.
     * 
     * Учитывает всё, что влияет на конфигурацию исполнения:
     * - SAPI (cli, fpm-fcgi, apache2handler, ...)
     * - путь к бинарнику
     * - версию PHP
     * - загруженный php.ini и просканированные доп. .ini
     * @return \Closure(): string
     */
    static function phpRuntimeFingerprint(): \Closure
    {
        $closure = _Other::__asClosure('phpRuntimeFingerprint');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template T of object
     * @return \Closure(T|class-string<T> $scope, string[] $props): array
     */
    static function propsFromScope(): \Closure
    {
        $closure = _Other::__asClosure('propsFromScope');
        /** @var \Closure(T|class-string<T> $scope, string[] $props): array $closure */
        return $closure;
    }

    /**
     * @author Internet
     * @return \Closure(?array $_server = null)
     */
    static function requestHeaders(): \Closure
    {
        $closure = _Other::__asClosure('requestHeaders');
        /** @var \Closure(?array $_server = null) $closure */
        return $closure;
    }

    /**
     * @author Symfony
     * @deprecated use requestHeaders_m2
     * @return \Closure(?array $_server = null): array
     */
    static function requestHeadersV2(): \Closure
    {
        $closure = _Other::__asClosure('requestHeadersV2');
        /** @var \Closure(?array $_server = null): array $closure */
        return $closure;
    }

    /**
     * @author Symfony
     * @return \Closure(?array $_server = null): array
     */
    static function requestHeaders_m2(): \Closure
    {
        $closure = _Other::__asClosure('requestHeaders_m2');
        /** @var \Closure(?array $_server = null): array $closure */
        return $closure;
    }

    /**
     * @author Internet
     * @return \Closure(): string
     */
    static function requestMethod(): \Closure
    {
        $closure = _Other::__asClosure('requestMethod');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @return \Closure(resource $resource, string $pathToFile): ?string
     */
    static function resourceContentWriteToFile(): \Closure
    {
        $closure = _Other::__asClosure('resourceContentWriteToFile');
        /** @var \Closure(resource $resource, string $pathToFile): ?string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @return \Closure($resource): ?string
     */
    static function resourceContentWriteToTmpFile(): \Closure
    {
        $closure = _Other::__asClosure('resourceContentWriteToTmpFile');
        /** @var \Closure($resource): ?string $closure */
        return $closure;
    }

    /**
     * via php://temp
     * @author inilim
     * @todo tests
     * @return \Closure(string $string)
     */
    static function resourceFromString(): \Closure
    {
        $closure = _Other::__asClosure('resourceFromString');
        /** @var \Closure(string $string) $closure */
        return $closure;
    }

    /**
     * via tmpfile()
     * @author inilim
     * @todo tests
     * @return \Closure(string $string)
     */
    static function resourceFromString_m2(): \Closure
    {
        $closure = _Other::__asClosure('resourceFromString_m2');
        /** @var \Closure(string $string) $closure */
        return $closure;
    }

    /**
     * via create file
     * @author inilim
     * @todo tests
     * @return \Closure(string $string)
     */
    static function resourceFromString_m3(): \Closure
    {
        $closure = _Other::__asClosure('resourceFromString_m3');
        /** @var \Closure(string $string) $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @todo tests
     * @return \Closure(): ?string
     */
    static function sqliteLibVersion(): \Closure
    {
        $closure = _Other::__asClosure('sqliteLibVersion');
        /** @var \Closure(): ?string $closure */
        return $closure;
    }

    /**
     * INFO phpinfo берем из кеш файла
     * @author inilim
     * @todo tests
     * @return \Closure(bool $fresh = false): ?string
     */
    static function sqliteLibVersion_m2(): \Closure
    {
        $closure = _Other::__asClosure('sqliteLibVersion_m2');
        /** @var \Closure(bool $fresh = false): ?string $closure */
        return $closure;
    }

    /**
     * INFO version берем из обьекта \PDO
     * @author inilim
     * @todo tests
     * @ext pdo pdo_sqlite
     * @return \Closure(): ?string
     */
    static function sqliteLibVersion_m3(): \Closure
    {
        $closure = _Other::__asClosure('sqliteLibVersion_m3');
        /** @var \Closure(): ?string $closure */
        return $closure;
    }

    /**
     * @author https://github.com/kylekatarnls
     * @todo tests
     * @throws \InvalidArgumentException
     * @throws \ValueError
     * @return \Closure($message = '', $code = 0, ?\Throwable $previous = null): void
     */
    static function throwValueErrorIfAvailable(): \Closure
    {
        $closure = _Other::__asClosure('throwValueErrorIfAvailable');
        /** @var \Closure($message = '', $code = 0, ?\Throwable $previous = null): void $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template R of mixed
     * @template Time of int
     * @return \Closure(callable():R $callable): array
     */
    static function timedMsCall(): \Closure
    {
        $closure = _Other::__asClosure('timedMsCall');
        /** @var \Closure(callable():R $callable): array $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Conditionally compile classes from an array into a CSS class list.
     * @return \Closure(array $array): string
     */
    static function toCssClasses(): \Closure
    {
        $closure = _Other::__asClosure('toCssClasses');
        /** @var \Closure(array $array): string $closure */
        return $closure;
    }

    /**
     * @author Laravel
     * Conditionally compile styles from an array into a style list.
     * @return \Closure(array $array): string
     */
    static function toCssStyles(): \Closure
    {
        $closure = _Other::__asClosure('toCssStyles');
        /** @var \Closure(array $array): string $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template C of mixed
     * @template D of mixed
     * @return \Closure(callable(...A):C $callable, array<A> $args = [], D $default = null): array
     */
    static function tryCallCallable(): \Closure
    {
        $closure = _Other::__asClosure('tryCallCallable');
        /** @var \Closure(callable(...A):C $callable, array<A> $args = [], D $default = null): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of mixed
     * @return \Closure(object|class-string $objectOrClass, string $methodName, array $args = [], T $default = null): array
     */
    static function tryCallMethod(): \Closure
    {
        $closure = _Other::__asClosure('tryCallMethod');
        /** @var \Closure(object|class-string $objectOrClass, string $methodName, array $args = [], T $default = null): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template TResult
     * @template TObj of \stdClass
     * @return \Closure(callable(TObj):TResult $callable, ?callable $handler, int $errorLevels = \E_ALL)
     */
    static function tryCallWithErrHandler(): \Closure
    {
        $closure = _Other::__asClosure('tryCallWithErrHandler');
        /** @var \Closure(callable(TObj):TResult $callable, ?callable $handler, int $errorLevels = \E_ALL) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template TResult
     * @template TObj of \stdClass
     * @return \Closure(callable(TObj):TResult $callable, ?callable $handler = null, int $errorLevels = \E_ALL)
     */
    static function tryCallWithErrHandler_m2(): \Closure
    {
        $closure = _Other::__asClosure('tryCallWithErrHandler_m2');
        /** @var \Closure(callable(TObj):TResult $callable, ?callable $handler = null, int $errorLevels = \E_ALL) $closure */
        return $closure;
    }

    /**
     * @author guzzle/guzzle
     * Safely opens a PHP stream resource using a filename.
     * 
     * When fopen fails, PHP normally raises a warning. This function adds an
     * error handler that checks for errors and throws an exception instead.
     * 
     * 
     * 
     * @throws \RuntimeException if the file cannot be opened
     * @return \Closure(string $filename, string $mode)
     */
    static function tryFopen(): \Closure
    {
        $closure = _Other::__asClosure('tryFopen');
        /** @var \Closure(string $filename, string $mode) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(string $name)
     */
    static function unprefixVar(): \Closure
    {
        $closure = _Other::__asClosure('unprefixVar');
        /** @var \Closure(string $name) $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure($value): string
     */
    static function valueToString(): \Closure
    {
        $closure = _Other::__asClosure('valueToString');
        /** @var \Closure($value): string $closure */
        return $closure;
    }

}