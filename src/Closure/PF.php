<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\PF as _PF;

/**
 * Generated typed closure accessors for \Inilim\Tool\PF.
 */
final class PF
{
    /**
     * @author symfony/polyfill
     * @template TKey of int|string
     * @template TValue
     * @return \Closure(array<TKey, TValue> $array, callable $callback): bool
     */
    static function array_all(): \Closure
    {
        $closure = _PF::__asClosure('array_all');
        /** @var \Closure(array<TKey, TValue> $array, callable $callback): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @template TKey of int|string
     * @template TValue
     * @return \Closure(array<TKey, TValue> $array, callable $callback): bool
     */
    static function array_any(): \Closure
    {
        $closure = _PF::__asClosure('array_any');
        /** @var \Closure(array<TKey, TValue> $array, callable $callback): bool $closure */
        return $closure;
    }

    /**
     * Iterates over each value in the <b>array</b>
     * passing them to the <b>callback</b> function.
     * If the <b>callback</b> function returns true, the
     * current value from <b>array</b> is returned into
     * the result array. Array keys are preserved.
     * @link https://php.net/manual/en/function.array-filter.php
     * @template TKey of int|string
     * @template TValue
     * @return \Closure(array<TKey, TValue> $array, ?callable $callback = null, int $mode = 0): array
     */
    static function array_filter(): \Closure
    {
        $closure = _PF::__asClosure('array_filter');
        /** @var \Closure(array<TKey, TValue> $array, ?callable $callback = null, int $mode = 0): array $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @template TKey of int|string
     * @template TValue
     * @return \Closure(array<TKey, TValue> $array, callable $callback)
     */
    static function array_find(): \Closure
    {
        $closure = _PF::__asClosure('array_find');
        /** @var \Closure(array<TKey, TValue> $array, callable $callback) $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @template TKey of int|string
     * @template TValue
     * @return \Closure(array<TKey, TValue> $array, callable $callback)
     */
    static function array_find_key(): \Closure
    {
        $closure = _PF::__asClosure('array_find_key');
        /** @var \Closure(array<TKey, TValue> $array, callable $callback) $closure */
        return $closure;
    }

    /**
     * @template T
     * @return \Closure(array<T> $array)
     */
    static function array_first(): \Closure
    {
        $closure = _PF::__asClosure('array_first');
        /** @var \Closure(array<T> $array) $closure */
        return $closure;
    }

    /**
     * @template T
     * @return \Closure(array $array): bool
     */
    static function array_is_list(): \Closure
    {
        $closure = _PF::__asClosure('array_is_list');
        /** @var \Closure(array $array): bool $closure */
        return $closure;
    }

    /**
     * @template T
     * @return \Closure(array<T> $array)
     */
    static function array_last(): \Closure
    {
        $closure = _PF::__asClosure('array_last');
        /** @var \Closure(array<T> $array) $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure(string $num1, string $num2, ?int $scale = null): ?array
     */
    static function bcdivmod(): \Closure
    {
        $closure = _PF::__asClosure('bcdivmod');
        /** @var \Closure(string $num1, string $num2, ?int $scale = null): ?array $closure */
        return $closure;
    }

    /**
     * @author kylekatarnls <kylekatarnls@gmail.com>
     * @template Value
     * @template Minimum
     * @return \Closure(Value $value, Minimum $min, $max)
     */
    static function clamp(): \Closure
    {
        $closure = _PF::__asClosure('clamp');
        /** @var \Closure(Value $value, Minimum $min, $max) $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * Returns TRUE if every character in text is either a letter or a digit, FALSE otherwise.
     * @see https://php.net/ctype-alnum
     * @return \Closure($text): bool
     */
    static function ctype_alnum(): \Closure
    {
        $closure = _PF::__asClosure('ctype_alnum');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * Returns TRUE if every character in text is a letter, FALSE otherwise.
     * @see https://php.net/ctype-alpha
     * @return \Closure($text): bool
     */
    static function ctype_alpha(): \Closure
    {
        $closure = _PF::__asClosure('ctype_alpha');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * Returns TRUE if every character in text is a control character from the current locale, FALSE otherwise.
     * @see https://php.net/ctype-cntrl
     * @return \Closure($text): bool
     */
    static function ctype_cntrl(): \Closure
    {
        $closure = _PF::__asClosure('ctype_cntrl');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * Returns TRUE if every character in the string text is a decimal digit, FALSE otherwise.
     * @see https://php.net/ctype-digit
     * @return \Closure($text): bool
     */
    static function ctype_digit(): \Closure
    {
        $closure = _PF::__asClosure('ctype_digit');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_graph(): \Closure
    {
        $closure = _PF::__asClosure('ctype_graph');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_lower(): \Closure
    {
        $closure = _PF::__asClosure('ctype_lower');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_print(): \Closure
    {
        $closure = _PF::__asClosure('ctype_print');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_punct(): \Closure
    {
        $closure = _PF::__asClosure('ctype_punct');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_space(): \Closure
    {
        $closure = _PF::__asClosure('ctype_space');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_upper(): \Closure
    {
        $closure = _PF::__asClosure('ctype_upper');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure($text): bool
     */
    static function ctype_xdigit(): \Closure
    {
        $closure = _PF::__asClosure('ctype_xdigit');
        /** @var \Closure($text): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(float $dividend, float $divisor): float
     */
    static function fdiv(): \Closure
    {
        $closure = _PF::__asClosure('fdiv');
        /** @var \Closure(float $dividend, float $divisor): float $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure(float $num, float $exponent): float
     */
    static function fpow(): \Closure
    {
        $closure = _PF::__asClosure('fpow');
        /** @var \Closure(float $num, float $exponent): float $closure */
        return $closure;
    }

    /**
     * @return \Closure(mixed $value)
     */
    static function get_debug_type(): \Closure
    {
        $closure = _PF::__asClosure('get_debug_type');
        /** @var \Closure(mixed $value) $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure(): ?callable
     */
    static function get_error_handler(): \Closure
    {
        $closure = _PF::__asClosure('get_error_handler');
        /** @var \Closure(): ?callable $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure(): ?callable
     */
    static function get_exception_handler(): \Closure
    {
        $closure = _PF::__asClosure('get_exception_handler');
        /** @var \Closure(): ?callable $closure */
        return $closure;
    }

    /**
     * @return \Closure($res): int
     */
    static function get_resource_id(): \Closure
    {
        $closure = _PF::__asClosure('get_resource_id');
        /** @var \Closure($res): int $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure(string $string, int $length)
     */
    static function grapheme_str_split(): \Closure
    {
        $closure = _PF::__asClosure('grapheme_str_split');
        /** @var \Closure(string $string, int $length) $closure */
        return $closure;
    }

    /**
     * @author Ion Bazan <ion.bazan@gmail.com>
     * @author Pierre Ambroise <pierre27.ambroise@gmail.com>
     * @return \Closure(string $json, int $depth = 512, int $flags = 0): bool
     */
    static function json_validate(): \Closure
    {
        $closure = _PF::__asClosure('json_validate');
        /** @var \Closure(string $json, int $depth = 512, int $flags = 0): bool $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @ext mbstring
     * @return \Closure(string $string, ?string $encoding = null): string
     */
    static function mb_lcfirst(): \Closure
    {
        $closure = _PF::__asClosure('mb_lcfirst');
        /** @var \Closure(string $string, ?string $encoding = null): string $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @ext mbstring
     * @return \Closure(string $string, ?string $characters = null, ?string $encoding = null): string
     */
    static function mb_ltrim(): \Closure
    {
        $closure = _PF::__asClosure('mb_ltrim');
        /** @var \Closure(string $string, ?string $characters = null, ?string $encoding = null): string $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @ext mbstring
     * @return \Closure(string $string, ?string $characters = null, ?string $encoding = null): string
     */
    static function mb_rtrim(): \Closure
    {
        $closure = _PF::__asClosure('mb_rtrim');
        /** @var \Closure(string $string, ?string $characters = null, ?string $encoding = null): string $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @ext mbstring
     * @return \Closure(string $string, int $length, string $pad_string = ' ', int $pad_type = \STR_PAD_RIGHT, ?string $encoding = null): string
     */
    static function mb_str_pad(): \Closure
    {
        $closure = _PF::__asClosure('mb_str_pad');
        /** @var \Closure(string $string, int $length, string $pad_string = ' ', int $pad_type = \STR_PAD_RIGHT, ?string $encoding = null): string $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @ext mbstring
     * @return \Closure(string $string, ?string $characters = null, ?string $encoding = null): string
     */
    static function mb_trim(): \Closure
    {
        $closure = _PF::__asClosure('mb_trim');
        /** @var \Closure(string $string, ?string $characters = null, ?string $encoding = null): string $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @ext mbstring
     * @return \Closure(string $string, ?string $encoding = null): string
     */
    static function mb_ucfirst(): \Closure
    {
        $closure = _PF::__asClosure('mb_ucfirst');
        /** @var \Closure(string $string, ?string $encoding = null): string $closure */
        return $closure;
    }

    /**
     * @author inilim/tools
     * @return \Closure(): void
     */
    static function preg_error_clear_last(): \Closure
    {
        $closure = _PF::__asClosure('preg_error_clear_last');
        /** @var \Closure(): void $closure */
        return $closure;
    }

    /**
     * @author symfony/polyfill
     * @return \Closure(): string
     */
    static function preg_last_error_msg(): \Closure
    {
        $closure = _PF::__asClosure('preg_last_error_msg');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function str_contains(): \Closure
    {
        $closure = _PF::__asClosure('str_contains');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * @author Ion Bazan <ion.bazan@gmail.com>
     * @author Pierre Ambroise <pierre27.ambroise@gmail.com>
     * @return \Closure(string $string): string
     */
    static function str_decrement(): \Closure
    {
        $closure = _PF::__asClosure('str_decrement');
        /** @var \Closure(string $string): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function str_ends_with(): \Closure
    {
        $closure = _PF::__asClosure('str_ends_with');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * @author Ion Bazan <ion.bazan@gmail.com>
     * @author Pierre Ambroise <pierre27.ambroise@gmail.com>
     * @return \Closure(string $string): string
     */
    static function str_increment(): \Closure
    {
        $closure = _PF::__asClosure('str_increment');
        /** @var \Closure(string $string): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function str_starts_with(): \Closure
    {
        $closure = _PF::__asClosure('str_starts_with');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

}