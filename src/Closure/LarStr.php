<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\LarStr as _LarStr;

/**
 * Generated typed closure accessors for \Inilim\Tool\LarStr.
 */
final class LarStr
{
    /**
     * Convert a value to camel case.
     * @return \Closure(string $value)
     */
    static function camel(): \Closure
    {
        $closure = _LarStr::__asClosure('camel');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Determine if a given string contains a given substring.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $haystack, string|iterable<string> $needles, bool $ignoreCase = false)
     */
    static function contains(): \Closure
    {
        $closure = _LarStr::__asClosure('contains');
        /** @var \Closure(string $haystack, string|iterable<string> $needles, bool $ignoreCase = false) $closure */
        return $closure;
    }

    /**
     * Determine if a given string contains all array values.
     * @return \Closure(string $haystack, iterable<string> $needles, bool $ignoreCase = false)
     */
    static function containsAll(): \Closure
    {
        $closure = _LarStr::__asClosure('containsAll');
        /** @var \Closure(string $haystack, iterable<string> $needles, bool $ignoreCase = false) $closure */
        return $closure;
    }

    /**
     * Cap a string with a single instance of a given value.
     * @return \Closure(string $value, string $cap)
     */
    static function finish(): \Closure
    {
        $closure = _LarStr::__asClosure('finish');
        /** @var \Closure(string $value, string $cap) $closure */
        return $closure;
    }

    /**
     * Decode the given Base64 encoded string.
     * @return \Closure(string $string, bool $strict = false)
     */
    static function fromBase64(): \Closure
    {
        $closure = _LarStr::__asClosure('fromBase64');
        /** @var \Closure(string $string, bool $strict = false) $closure */
        return $closure;
    }

    /**
     * Convert the given string to proper case for each word.
     * @return \Closure(string $value)
     */
    static function headline(): \Closure
    {
        $closure = _LarStr::__asClosure('headline');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Get the "initials" representing each word in the provided string, optionally capitalizing.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $value, bool $capitalize = false)
     */
    static function initials(): \Closure
    {
        $closure = _LarStr::__asClosure('initials');
        /** @var \Closure(string $value, bool $capitalize = false) $closure */
        return $closure;
    }

    /**
     * Determine if a given string is 7 bit ASCII.
     * @return \Closure(string $value)
     */
    static function isAscii(): \Closure
    {
        $closure = _LarStr::__asClosure('isAscii');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Make a string's first character lowercase.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $string)
     */
    static function lcfirst(): \Closure
    {
        $closure = _LarStr::__asClosure('lcfirst');
        /** @var \Closure(string $string) $closure */
        return $closure;
    }

    /**
     * Return the length of the given string.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $value, string|null $encoding = null)
     */
    static function length(): \Closure
    {
        $closure = _LarStr::__asClosure('length');
        /** @var \Closure(string $value, string|null $encoding = null) $closure */
        return $closure;
    }

    /**
     * Convert the given string to lower-case.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $value)
     */
    static function lower(): \Closure
    {
        $closure = _LarStr::__asClosure('lower');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Remove all whitespace from the beginning of a string.
     * @return \Closure(string $value, string|null $charlist = null)
     */
    static function ltrim(): \Closure
    {
        $closure = _LarStr::__asClosure('ltrim');
        /** @var \Closure(string $value, string|null $charlist = null) $closure */
        return $closure;
    }

    /**
     * Masks a portion of a string with a repeated character.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $string, string $character, int $index, int|null $length = null, string $encoding = 'UTF-8')
     */
    static function mask(): \Closure
    {
        $closure = _LarStr::__asClosure('mask');
        /** @var \Closure(string $string, string $character, int $index, int|null $length = null, string $encoding = 'UTF-8') $closure */
        return $closure;
    }

    /**
     * Remove all non-numeric characters from a string.
     * @return \Closure(string|string[] $value)
     */
    static function numbers(): \Closure
    {
        $closure = _LarStr::__asClosure('numbers');
        /** @var \Closure(string|string[] $value) $closure */
        return $closure;
    }

    /**
     * Replace the given value in the given string.
     * @return \Closure(string|iterable<string> $search, string|iterable<string> $replace, string|iterable<string> $subject, bool $caseSensitive = true)
     */
    static function replace(): \Closure
    {
        $closure = _LarStr::__asClosure('replace');
        /** @var \Closure(string|iterable<string> $search, string|iterable<string> $replace, string|iterable<string> $subject, bool $caseSensitive = true) $closure */
        return $closure;
    }

    /**
     * Replace a given value in the string sequentially with an array.
     * @return \Closure(string $search, iterable<string> $replace, string $subject)
     */
    static function replaceArray(): \Closure
    {
        $closure = _LarStr::__asClosure('replaceArray');
        /** @var \Closure(string $search, iterable<string> $replace, string $subject) $closure */
        return $closure;
    }

    /**
     * Remove all whitespace from the end of a string.
     * @return \Closure(string $value, string|null $charlist = null)
     */
    static function rtrim(): \Closure
    {
        $closure = _LarStr::__asClosure('rtrim');
        /** @var \Closure(string $value, string|null $charlist = null) $closure */
        return $closure;
    }

    /**
     * Begin a string with a single instance of a given value.
     * @return \Closure(string $value, string $prefix)
     */
    static function start(): \Closure
    {
        $closure = _LarStr::__asClosure('start');
        /** @var \Closure(string $value, string $prefix) $closure */
        return $closure;
    }

    /**
     * Convert a value to studly caps case.
     * @return \Closure(string $value, bool $normalize = false)
     */
    static function studly(): \Closure
    {
        $closure = _LarStr::__asClosure('studly');
        /** @var \Closure(string $value, bool $normalize = false) $closure */
        return $closure;
    }

    /**
     * Returns the portion of the string specified by the start and length parameters.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $string, int $start, int|null $length = null, string $encoding = 'UTF-8')
     */
    static function substr(): \Closure
    {
        $closure = _LarStr::__asClosure('substr');
        /** @var \Closure(string $string, int $start, int|null $length = null, string $encoding = 'UTF-8') $closure */
        return $closure;
    }

    /**
     * Replace text within a portion of a string.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string|string[] $string, string|string[] $replace, int|int[] $offset = 0, int|int[]|null $length = null)
     */
    static function substrReplace(): \Closure
    {
        $closure = _LarStr::__asClosure('substrReplace');
        /** @var \Closure(string|string[] $string, string|string[] $replace, int|int[] $offset = 0, int|int[]|null $length = null) $closure */
        return $closure;
    }

    /**
     * Convert the given string to proper case.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $value)
     */
    static function title(): \Closure
    {
        $closure = _LarStr::__asClosure('title');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Convert the given string to Base64 encoding.
     * @return \Closure(string $string): string
     */
    static function toBase64(): \Closure
    {
        $closure = _LarStr::__asClosure('toBase64');
        /** @var \Closure(string $string): string $closure */
        return $closure;
    }

    /**
     * Convert the given value to a string or return the given fallback on failure.
     * @return \Closure(mixed $value, string $fallback)
     */
    static function toStringOr(): \Closure
    {
        $closure = _LarStr::__asClosure('toStringOr');
        /** @var \Closure(mixed $value, string $fallback) $closure */
        return $closure;
    }

    /**
     * Remove all whitespace from both ends of a string.
     * @return \Closure(string $value, string|null $charlist = null)
     */
    static function trim(): \Closure
    {
        $closure = _LarStr::__asClosure('trim');
        /** @var \Closure(string $value, string|null $charlist = null) $closure */
        return $closure;
    }

    /**
     * Make a string's first character uppercase.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $string)
     */
    static function ucfirst(): \Closure
    {
        $closure = _LarStr::__asClosure('ucfirst');
        /** @var \Closure(string $string) $closure */
        return $closure;
    }

    /**
     * Split a string into pieces by uppercase characters.
     * @return \Closure(string $string)
     */
    static function ucsplit(): \Closure
    {
        $closure = _LarStr::__asClosure('ucsplit');
        /** @var \Closure(string $string) $closure */
        return $closure;
    }

    /**
     * Capitalize the first character of each word in a string.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $string, string $separators = " \t\r\n\f\v")
     */
    static function ucwords(): \Closure
    {
        $closure = _LarStr::__asClosure('ucwords');
        /** @var \Closure(string $string, string $separators = " \t\r\n\f\v") $closure */
        return $closure;
    }

    /**
     * Convert the given string to upper-case.
     * 
     * 
     * @ext mbstring
     * @return \Closure(string $value)
     */
    static function upper(): \Closure
    {
        $closure = _LarStr::__asClosure('upper');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Wrap a string to a given number of characters.
     * @return \Closure(string $string, int $characters = 75, string $break = "\n", bool $cutLongWords = false)
     */
    static function wordWrap(): \Closure
    {
        $closure = _LarStr::__asClosure('wordWrap');
        /** @var \Closure(string $string, int $characters = 75, string $break = "\n", bool $cutLongWords = false) $closure */
        return $closure;
    }

}