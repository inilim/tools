<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Str as _Str;

/**
 * Generated typed closure accessors for \Inilim\Tool\Str.
 */
final class Str
{
    /**
     * @deprecated use PF::str_contains
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function _contains(): \Closure
    {
        $closure = _Str::__asClosure('_contains');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function _endsWith(): \Closure
    {
        $closure = _Str::__asClosure('_endsWith');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * Get the string matching the given pattern.
     * @return \Closure(string $pattern, string $subject)
     */
    static function _match(): \Closure
    {
        $closure = _Str::__asClosure('_match');
        /** @var \Closure(string $pattern, string $subject) $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function _startsWith(): \Closure
    {
        $closure = _Str::__asClosure('_startsWith');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * Return the remainder of a string after the first occurrence of a given value.
     * @return \Closure(string $subject, string $search): string
     */
    static function after(): \Closure
    {
        $closure = _Str::__asClosure('after');
        /** @var \Closure(string $subject, string $search): string $closure */
        return $closure;
    }

    /**
     * Return the remainder of a string after the last occurrence of a given value.
     * @return \Closure(string $subject, string $search): string
     */
    static function afterLast(): \Closure
    {
        $closure = _Str::__asClosure('afterLast');
        /** @var \Closure(string $subject, string $search): string $closure */
        return $closure;
    }

    /**
     * Convert the given string to APA-style title case.
     * 
     * See: https://apastyle.apa.org/style-grammar-guidelines/capitalization/title-case
     * @ext mbstring
     * @return \Closure(string $value)
     */
    static function apa(): \Closure
    {
        $closure = _Str::__asClosure('apa');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * Get the portion of a string before the first occurrence of a given value.
     * @return \Closure(string $subject, string $search): string
     */
    static function before(): \Closure
    {
        $closure = _Str::__asClosure('before');
        /** @var \Closure(string $subject, string $search): string $closure */
        return $closure;
    }

    /**
     * Get the portion of a string before the last occurrence of a given value.
     * @ext mbstring
     * @return \Closure(string $subject, string $search): string
     */
    static function beforeLast(): \Closure
    {
        $closure = _Str::__asClosure('beforeLast');
        /** @var \Closure(string $subject, string $search): string $closure */
        return $closure;
    }

    /**
     * Get the portion of a string between two given values.
     * @return \Closure(string $subject, string $from, string $to): string
     */
    static function between(): \Closure
    {
        $closure = _Str::__asClosure('between');
        /** @var \Closure(string $subject, string $from, string $to): string $closure */
        return $closure;
    }

    /**
     * Get the smallest possible portion of a string between two given values.
     * @return \Closure(string $subject, string $from, string $to): string
     */
    static function betweenFirst(): \Closure
    {
        $closure = _Str::__asClosure('betweenFirst');
        /** @var \Closure(string $subject, string $from, string $to): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Convert a value to camel case.
     * @return \Closure(string $value)
     */
    static function camel(): \Closure
    {
        $closure = _Str::__asClosure('camel');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * mb_strcasecmp
     * @ext mbstring
     * @return \Closure(string $str1, string $str2, string $encoding = 'UTF-8'): int
     */
    static function casecmp(): \Closure
    {
        $closure = _Str::__asClosure('casecmp');
        /** @var \Closure(string $str1, string $str2, string $encoding = 'UTF-8'): int $closure */
        return $closure;
    }

    /**
     * Get the character at the specified index.
     * @ext mbstring
     * @return \Closure(string $subject, int $index)
     */
    static function charAt(): \Closure
    {
        $closure = _Str::__asClosure('charAt');
        /** @var \Closure(string $subject, int $index) $closure */
        return $closure;
    }

    /**
     * Remove the given string(s) if it exists at the end of the haystack.
     * @return \Closure(string $subject, $needle): string
     */
    static function chopEnd(): \Closure
    {
        $closure = _Str::__asClosure('chopEnd');
        /** @var \Closure(string $subject, $needle): string $closure */
        return $closure;
    }

    /**
     * Remove the given string(s) if it exists at the start of the haystack.
     * @return \Closure(string $subject, $needle): string
     */
    static function chopStart(): \Closure
    {
        $closure = _Str::__asClosure('chopStart');
        /** @var \Closure(string $subject, $needle): string $closure */
        return $closure;
    }

    /**
     * Determine if a given string contains a given substring.
     * @return \Closure(string $haystack, $needles, bool $ignoreCase = false): bool
     */
    static function contains(): \Closure
    {
        $closure = _Str::__asClosure('contains');
        /** @var \Closure(string $haystack, $needles, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * Determine if a given string contains all array values.
     * @return \Closure(string $haystack, iterable $needles, bool $ignoreCase = false): bool
     */
    static function containsAll(): \Closure
    {
        $closure = _Str::__asClosure('containsAll');
        /** @var \Closure(string $haystack, iterable $needles, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * Convert the case of a string.
     * @ext mbstring
     * @return \Closure(string $string, int $mode = \Inilim\Tool\PF::MB_CASE_FOLD, ?string $encoding = 'UTF-8')
     */
    static function convertCase(): \Closure
    {
        $closure = _Str::__asClosure('convertCase');
        /** @var \Closure(string $string, int $mode = \Inilim\Tool\PF::MB_CASE_FOLD, ?string $encoding = 'UTF-8') $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Indicate that random strings should be created normally and not using a custom factory.
     * @return \Closure()
     */
    static function createRandomStringsNormally(): \Closure
    {
        $closure = _Str::__asClosure('createRandomStringsNormally');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Set the callable that will be used to generate random strings.
     * @return \Closure(?callable $factory = null)
     */
    static function createRandomStringsUsing(): \Closure
    {
        $closure = _Str::__asClosure('createRandomStringsUsing');
        /** @var \Closure(?callable $factory = null) $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Set the sequence that will be used to generate random strings.
     * @return \Closure(array $sequence, ?callable $whenMissing = null)
     */
    static function createRandomStringsUsingSequence(): \Closure
    {
        $closure = _Str::__asClosure('createRandomStringsUsingSequence');
        /** @var \Closure(array $sequence, ?callable $whenMissing = null) $closure */
        return $closure;
    }

    /**
     * Replace consecutive instances of a given character with a single character in the given string.
     * @return \Closure(string $string, string $character = ' ')
     */
    static function deduplicate(): \Closure
    {
        $closure = _Str::__asClosure('deduplicate');
        /** @var \Closure(string $string, string $character = ' ') $closure */
        return $closure;
    }

    /**
     * Determine if a given string doesn't contain a given substring.
     * @return \Closure(string $haystack, $needles, bool $ignoreCase = false): bool
     */
    static function doesntContain(): \Closure
    {
        $closure = _Str::__asClosure('doesntContain');
        /** @var \Closure(string $haystack, $needles, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Determine if a given string doesn't end with a given substring.
     * @return \Closure(string $haystack, $needles): bool
     */
    static function doesntEndWith(): \Closure
    {
        $closure = _Str::__asClosure('doesntEndWith');
        /** @var \Closure(string $haystack, $needles): bool $closure */
        return $closure;
    }

    /**
     * @author laravel
     * 
     * Determine if a given string doesn't start with a given substring.
     * @return \Closure(string $haystack, string|iterable<string> $needles): ($needles is array{} ? true : ($haystack is non-empty-string ? bool : true))
     */
    static function doesntStartWith(): \Closure
    {
        $closure = _Str::__asClosure('doesntStartWith');
        /** @var \Closure(string $haystack, string|iterable<string> $needles): ($needles is array{} ? true : ($haystack is non-empty-string ? bool : true)) $closure */
        return $closure;
    }

    /**
     * Determine if a given string ends with a given substring.
     * @return \Closure(string $haystack, $needles, bool $ignoreCase = false): bool
     */
    static function endsWith(): \Closure
    {
        $closure = _Str::__asClosure('endsWith');
        /** @var \Closure(string $haystack, $needles, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $text)
     */
    static function ent2ncr(): \Closure
    {
        $closure = _Str::__asClosure('ent2ncr');
        /** @var \Closure(string $text) $closure */
        return $closure;
    }

    /**
     * Extracts an excerpt from text that matches the first instance of a phrase.
     * 
     * @ext mbstring
     * @return \Closure(string $text, string $phrase = '', array{radius?:int,omission?:string} $options = [])
     */
    static function excerpt(): \Closure
    {
        $closure = _Str::__asClosure('excerpt');
        /** @var \Closure(string $text, string $phrase = '', array{radius?:int,omission?:string} $options = []) $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Cap a string with a single instance of a given value.
     * @return \Closure(string $value, string $cap): string
     */
    static function finish(): \Closure
    {
        $closure = _Str::__asClosure('finish');
        /** @var \Closure(string $value, string $cap): string $closure */
        return $closure;
    }

    /**
     * @author deepseek
     * Преобразовать полноширинные цифры в обычные
     * @todo tests
     * @return \Closure(string $str): string
     */
    static function fullwidthToHalfwidth(): \Closure
    {
        $closure = _Str::__asClosure('fullwidthToHalfwidth');
        /** @var \Closure(string $str): string $closure */
        return $closure;
    }

    /**
     * count segments url path
     * @return \Closure(string $path): int
     */
    static function getCountSegmentsPath(): \Closure
    {
        $closure = _Str::__asClosure('getCountSegmentsPath');
        /** @var \Closure(string $path): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $ncr)
     */
    static function getEntByNcr(): \Closure
    {
        $closure = _Str::__asClosure('getEntByNcr');
        /** @var \Closure(string $ncr) $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $ent)
     */
    static function getNcrByEnt(): \Closure
    {
        $closure = _Str::__asClosure('getNcrByEnt');
        /** @var \Closure(string $ent) $closure */
        return $closure;
    }

    /**
     * segment url path |
     * "/sites/16/page/36/settings" | 0 - "sites" | 1 - "16" | 2 - "page" | 3 - "36" | 4 - "settings" | 5 - NULL
     * @return \Closure(string $path, int $segment): ?string
     */
    static function getSegmentPath(): \Closure
    {
        $closure = _Str::__asClosure('getSegmentPath');
        /** @var \Closure(string $path, int $segment): ?string $closure */
        return $closure;
    }

    /**
     * segments url path
     * @return \Closure(string $path): array
     */
    static function getSegmentsPath(): \Closure
    {
        $closure = _Str::__asClosure('getSegmentsPath');
        /** @var \Closure(string $path): array $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr::...
     * Convert the given string to proper case for each word.
     * @return \Closure(string $value)
     */
    static function headline(): \Closure
    {
        $closure = _Str::__asClosure('headline');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @ext mbstring
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function iContainsOnce(): \Closure
    {
        $closure = _Str::__asClosure('iContainsOnce');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @ext mbstring
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function iEndsWithOnce(): \Closure
    {
        $closure = _Str::__asClosure('iEndsWithOnce');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @ext mbstring
     * @return \Closure(string $haystack, string $needle): bool
     */
    static function iStartsWithOnce(): \Closure
    {
        $closure = _Str::__asClosure('iStartsWithOnce');
        /** @var \Closure(string $haystack, string $needle): bool $closure */
        return $closure;
    }

    /**
     * @ext mbstring
     * @return \Closure(string $string, array $parts, string $separator = '/', string $encoding = 'UTF-8'): string
     */
    static function insertBetweenSubstrAfterMerge(): \Closure
    {
        $closure = _Str::__asClosure('insertBetweenSubstrAfterMerge');
        /** @var \Closure(string $string, array $parts, string $separator = '/', string $encoding = 'UTF-8'): string $closure */
        return $closure;
    }

    /**
     * Determine if a given string matches a given pattern.
     * @ext mbstring
     * @return \Closure($pattern, string $value, $ignoreCase = false): bool
     */
    static function is(): \Closure
    {
        $closure = _Str::__asClosure('is');
        /** @var \Closure($pattern, string $value, $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * Determine if a given string matches a given pattern.
     * @return \Closure($pattern, string $value): bool
     */
    static function isMatch(): \Closure
    {
        $closure = _Str::__asClosure('isMatch');
        /** @var \Closure($pattern, string $value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $useragent): bool
     */
    static function isMobile(): \Closure
    {
        $closure = _Str::__asClosure('isMobile');
        /** @var \Closure(string $useragent): bool $closure */
        return $closure;
    }

    /**
     * @author laravel
     * @author symfony
     * Determine if a given value is a valid URL.
     * @return \Closure(string $value, array $protocols = []): bool
     */
    static function isUrl(): \Closure
    {
        $closure = _Str::__asClosure('isUrl');
        /** @var \Closure(string $value, array $protocols = []): bool $closure */
        return $closure;
    }

    /**
     * @author https://github.com/voku/portable-ascii
     * 
     * Checks if a string is 7-bit ASCII.
     * 
     * EXAMPLE: <code>
     * Str::is_ascii('白'); // false
     * </code>
     * 
     * 
     * @psalm-pure
     * @return \Closure(string $str): bool
     */
    static function is_ascii(): \Closure
    {
        $closure = _Str::__asClosure('is_ascii');
        /** @var \Closure(string $str): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(iterable $iterable, string $separator = ','): string
     */
    static function join(): \Closure
    {
        $closure = _Str::__asClosure('join');
        /** @var \Closure(iterable $iterable, string $separator = ','): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(array $iterable, string $separator = ','): string
     */
    static function joinKeys(): \Closure
    {
        $closure = _Str::__asClosure('joinKeys');
        /** @var \Closure(array $iterable, string $separator = ','): string $closure */
        return $closure;
    }

    /**
     * Convert a string to kebab case.
     * @return \Closure(string $value): string
     */
    static function kebab(): \Closure
    {
        $closure = _Str::__asClosure('kebab');
        /** @var \Closure(string $value): string $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr
     * 
     * Make a string's first character lowercase.
     * @return \Closure(string $string): string
     */
    static function lcfirst(): \Closure
    {
        $closure = _Str::__asClosure('lcfirst');
        /** @var \Closure(string $string): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $str, int|numeric-string $fromTo, $toFrom): bool
     */
    static function lenBetween(): \Closure
    {
        $closure = _Str::__asClosure('lenBetween');
        /** @var \Closure(string $str, int|numeric-string $fromTo, $toFrom): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $str, $equal): bool
     */
    static function lenEqual(): \Closure
    {
        $closure = _Str::__asClosure('lenEqual');
        /** @var \Closure(string $str, $equal): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr
     * Return the length of the given string.
     * @ext mbstring
     * @return \Closure(string $value, string|null $encoding = 'UTF-8'): int
     */
    static function length(): \Closure
    {
        $closure = _Str::__asClosure('length');
        /** @var \Closure(string $value, string|null $encoding = 'UTF-8'): int $closure */
        return $closure;
    }

    /**
     * @author inilim
     * Return the length of the given string.
     * Without mbstring
     * @return \Closure(string $value): int
     */
    static function length_m2(): \Closure
    {
        $closure = _Str::__asClosure('length_m2');
        /** @var \Closure(string $value): int $closure */
        return $closure;
    }

    /**
     * Limit the number of characters in a string.
     * @ext mbstring
     * @return \Closure(string $value, int $limit = 100, string $end = '...', bool $preserveWords = false): string
     */
    static function limit(): \Closure
    {
        $closure = _Str::__asClosure('limit');
        /** @var \Closure(string $value, int $limit = 100, string $end = '...', bool $preserveWords = false): string $closure */
        return $closure;
    }

    /**
     * @throws \InvalidArgumentException
     * @return \Closure(string $content, int $startLine = 0): \Generator<int,string>
     */
    static function lines(): \Closure
    {
        $closure = _Str::__asClosure('lines');
        /** @var \Closure(string $content, int $startLine = 0): \Generator<int,string> $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr::...
     * Convert the given string to lower-case.
     * @ext mbstring
     * @return \Closure(string $value, ?string $encoding = 'UTF-8'): string
     */
    static function lower(): \Closure
    {
        $closure = _Str::__asClosure('lower');
        /** @var \Closure(string $value, ?string $encoding = 'UTF-8'): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Remove all whitespace from the beginning of a string.
     * @return \Closure(string $value, string|null $charlist = null): string
     */
    static function ltrim(): \Closure
    {
        $closure = _Str::__asClosure('ltrim');
        /** @var \Closure(string $value, string|null $charlist = null): string $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr
     * 
     * Masks a portion of a string with a repeated character.
     * @ext mbstring
     * @return \Closure(string $string, string $character, int $index, ?int $length = null, string $encoding = 'UTF-8'): string
     */
    static function mask(): \Closure
    {
        $closure = _Str::__asClosure('mask');
        /** @var \Closure(string $string, string $character, int $index, ?int $length = null, string $encoding = 'UTF-8'): string $closure */
        return $closure;
    }

    /**
     * @author laravel
     * 
     * Get the string matching the given pattern.
     * @return \Closure(string $pattern, string $subject): array
     */
    static function matchAll(): \Closure
    {
        $closure = _Str::__asClosure('matchAll');
        /** @var \Closure(string $pattern, string $subject): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $text)
     */
    static function ncr2ent(): \Closure
    {
        $closure = _Str::__asClosure('ncr2ent');
        /** @var \Closure(string $text) $closure */
        return $closure;
    }

    /**
     * \r\n, \n\r, \n и \r > \s
     * @return \Closure(string $str, string $replace = ' ', bool $squish = false): string
     */
    static function nl2space(): \Closure
    {
        $closure = _Str::__asClosure('nl2space');
        /** @var \Closure(string $str, string $replace = ' ', bool $squish = false): string $closure */
        return $closure;
    }

    /**
     * Remove all non-numeric characters from a string.
     * @return \Closure(string[]|string $value)
     */
    static function numbers(): \Closure
    {
        $closure = _Str::__asClosure('numbers');
        /** @var \Closure(string[]|string $value) $closure */
        return $closure;
    }

    /**
     * Pad both sides of a string with another.
     * @ext mbstring
     * @return \Closure(string $value, int $length, string $pad = ' '): string
     */
    static function padBoth(): \Closure
    {
        $closure = _Str::__asClosure('padBoth');
        /** @var \Closure(string $value, int $length, string $pad = ' '): string $closure */
        return $closure;
    }

    /**
     * Pad the left side of a string with another.
     * @ext mbstring
     * @return \Closure(string $value, int $length, string $pad = ' '): string
     */
    static function padLeft(): \Closure
    {
        $closure = _Str::__asClosure('padLeft');
        /** @var \Closure(string $value, int $length, string $pad = ' '): string $closure */
        return $closure;
    }

    /**
     * Pad the right side of a string with another.
     * @ext mbstring
     * @return \Closure(string $value, int $length, string $pad = ' '): string
     */
    static function padRight(): \Closure
    {
        $closure = _Str::__asClosure('padRight');
        /** @var \Closure(string $value, int $length, string $pad = ' '): string $closure */
        return $closure;
    }

    /**
     * Parse a Class[@]method style callback into class and method.
     * @return \Closure(string $callback, ?string $default = null): array
     */
    static function parseCallback(): \Closure
    {
        $closure = _Str::__asClosure('parseCallback');
        /** @var \Closure(string $callback, ?string $default = null): array $closure */
        return $closure;
    }

    /**
     * new parse_url
     * @return \Closure(string $url)
     */
    static function parseUrl(): \Closure
    {
        $closure = _Str::__asClosure('parseUrl');
        /** @var \Closure(string $url) $closure */
        return $closure;
    }

    /**
     * Generate a random, secure password.
     * @return \Closure(int $length = 32, bool $letters = true, bool $numbers = true, bool $symbols = true, bool $spaces = false): string
     */
    static function password(): \Closure
    {
        $closure = _Str::__asClosure('password');
        /** @var \Closure(int $length = 32, bool $letters = true, bool $numbers = true, bool $symbols = true, bool $spaces = false): string $closure */
        return $closure;
    }

    /**
     * Converts line endings to platform-specific, i.e. \r\n on Windows and \n elsewhere.
     * Line endings are: \n, \r, \r\n, U+2028 line separator, U+2029 paragraph separator.
     * @return \Closure(string $s): string
     */
    static function platformNewLines(): \Closure
    {
        $closure = _Str::__asClosure('platformNewLines');
        /** @var \Closure(string $s): string $closure */
        return $closure;
    }

    /**
     * Find the multi-byte safe position of the first occurrence of a given substring in a string.
     * @ext mbstring
     * @return \Closure(string $haystack, string $needle, int $offset = 0, ?string $encoding = 'UTF-8')
     */
    static function position(): \Closure
    {
        $closure = _Str::__asClosure('position');
        /** @var \Closure(string $haystack, string $needle, int $offset = 0, ?string $encoding = 'UTF-8') $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Generate a more truly "random" alpha-numeric string.
     * @return \Closure(int $length = 16): string
     */
    static function random(): \Closure
    {
        $closure = _Str::__asClosure('random');
        /** @var \Closure(int $length = 16): string $closure */
        return $closure;
    }

    /**
     * Remove any occurrence of the given string in the subject.
     * @return \Closure(string|iterable<string> $search, string|iterable<string> $subject, bool $caseSensitive = true)
     */
    static function remove(): \Closure
    {
        $closure = _Str::__asClosure('remove');
        /** @var \Closure(string|iterable<string> $search, string|iterable<string> $subject, bool $caseSensitive = true) $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $s): string
     */
    static function removeEmptyLines(): \Closure
    {
        $closure = _Str::__asClosure('removeEmptyLines');
        /** @var \Closure(string $s): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $url)
     */
    static function removeWww(): \Closure
    {
        $closure = _Str::__asClosure('removeWww');
        /** @var \Closure(string $url) $closure */
        return $closure;
    }

    /**
     * Repeat the given string.
     * @return \Closure(string $string, int $times): string
     */
    static function repeat(): \Closure
    {
        $closure = _Str::__asClosure('repeat');
        /** @var \Closure(string $string, int $times): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Replace the given value in the given string.
     * @return \Closure(string|iterable<string> $search, string|iterable<string> $replace, string|iterable<string> $subject, bool $caseSensitive = true)
     */
    static function replace(): \Closure
    {
        $closure = _Str::__asClosure('replace');
        /** @var \Closure(string|iterable<string> $search, string|iterable<string> $replace, string|iterable<string> $subject, bool $caseSensitive = true) $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Replace a given value in the string sequentially with an array. |
     * 
     * $string = 'The event will take place between ? and ?'; |
     * $replaced = Str::replaceArray('?', ['8:30', '9:00'], $string); |
     * @return \Closure(string $search, iterable<string> $replace, string $subject)
     */
    static function replaceArray(): \Closure
    {
        $closure = _Str::__asClosure('replaceArray');
        /** @var \Closure(string $search, iterable<string> $replace, string $subject) $closure */
        return $closure;
    }

    /**
     * Replace the last occurrence of a given value if it appears at the end of the string.
     * @return \Closure(string $search, string $replace, string $subject)
     */
    static function replaceEnd(): \Closure
    {
        $closure = _Str::__asClosure('replaceEnd');
        /** @var \Closure(string $search, string $replace, string $subject) $closure */
        return $closure;
    }

    /**
     * Replace the first occurrence of a given value in the string.
     * @return \Closure(string $search, string $replace, string $subject)
     */
    static function replaceFirst(): \Closure
    {
        $closure = _Str::__asClosure('replaceFirst');
        /** @var \Closure(string $search, string $replace, string $subject) $closure */
        return $closure;
    }

    /**
     * Replace the last occurrence of a given value in the string.
     * @return \Closure(string $search, string $replace, string $subject)
     */
    static function replaceLast(): \Closure
    {
        $closure = _Str::__asClosure('replaceLast');
        /** @var \Closure(string $search, string $replace, string $subject) $closure */
        return $closure;
    }

    /**
     * Replace the patterns matching the given regular expression.
     * @return \Closure(string|string[] $pattern, (\Closure(array): string)|string[]|string $replace, string[]|string $subject, int $limit = -1)
     */
    static function replaceMatches(): \Closure
    {
        $closure = _Str::__asClosure('replaceMatches');
        /** @var \Closure(string|string[] $pattern, (\Closure(array): string)|string[]|string $replace, string[]|string $subject, int $limit = -1) $closure */
        return $closure;
    }

    /**
     * Replace the first occurrence of the given value if it appears at the start of the string.
     * @return \Closure(string $search, string $replace, string $subject)
     */
    static function replaceStart(): \Closure
    {
        $closure = _Str::__asClosure('replaceStart');
        /** @var \Closure(string $search, string $replace, string $subject) $closure */
        return $closure;
    }

    /**
     * Reverse the given string.
     * @return \Closure(string $value)
     */
    static function reverse(): \Closure
    {
        $closure = _Str::__asClosure('reverse');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Remove all whitespace from the end of a string.
     * @return \Closure(string $value, string|null $charlist = null): string
     */
    static function rtrim(): \Closure
    {
        $closure = _Str::__asClosure('rtrim');
        /** @var \Closure(string $value, string|null $charlist = null): string $closure */
        return $closure;
    }

    /**
     * @todo проблема с php74 preg_replace отдает null из-за модификатора "u"
     * Convert a string to snake case.
     * @return \Closure(string $value, string $delimiter = '_'): string
     */
    static function snake(): \Closure
    {
        $closure = _Str::__asClosure('snake');
        /** @var \Closure(string $value, string $delimiter = '_'): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * as mb_str_split, without ext mbstring
     * @return \Closure(string $string, int $length = 1): \Generator
     */
    static function split(): \Closure
    {
        $closure = _Str::__asClosure('split');
        /** @var \Closure(string $string, int $length = 1): \Generator $closure */
        return $closure;
    }

    /**
     * Remove all "extra" blank space from the given string.
     * @return \Closure(string $value)
     */
    static function squish(): \Closure
    {
        $closure = _Str::__asClosure('squish');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr
     * 
     * Begin a string with a single instance of a given value.
     * @return \Closure(string $value, string $prefix): string
     */
    static function start(): \Closure
    {
        $closure = _Str::__asClosure('start');
        /** @var \Closure(string $value, string $prefix): string $closure */
        return $closure;
    }

    /**
     * Determine if a given string starts with a given substring.
     * @return \Closure(string $haystack, string|iterable<string> $needles, bool $ignoreCase = false): bool
     */
    static function startsWith(): \Closure
    {
        $closure = _Str::__asClosure('startsWith');
        /** @var \Closure(string $haystack, string|iterable<string> $needles, bool $ignoreCase = false): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr::studly()
     * 
     * Convert a value to studly caps case.
     * @todo почемуто не отрабатывает callable как строка с namespace. function_exists выдает false, хотя функция входит в бандл
     * @return \Closure(string $value)
     */
    static function studly(): \Closure
    {
        $closure = _Str::__asClosure('studly');
        /** @var \Closure(string $value) $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Returns the portion of the string specified by the start and length parameters.
     * @ext mbstring
     * @return \Closure(string $string, int $start, ?int $length = null, string $encoding = 'UTF-8')
     */
    static function substr(): \Closure
    {
        $closure = _Str::__asClosure('substr');
        /** @var \Closure(string $string, int $start, ?int $length = null, string $encoding = 'UTF-8') $closure */
        return $closure;
    }

    /**
     * Returns the number of substring occurrences.
     * @return \Closure(string $haystack, string $needle, int $offset = 0, ?int $length = null): int
     */
    static function substrCount(): \Closure
    {
        $closure = _Str::__asClosure('substrCount');
        /** @var \Closure(string $haystack, string $needle, int $offset = 0, ?int $length = null): int $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr
     * 
     * Replace text within a portion of a string.
     * 
     * @ext mbstring
     * @return \Closure(string|string[] $string, string|string[] $replace, int|int[] $offset = 0, int|int[]|null $length = null)
     */
    static function substrReplace(): \Closure
    {
        $closure = _Str::__asClosure('substrReplace');
        /** @var \Closure(string|string[] $string, string|string[] $replace, int|int[] $offset = 0, int|int[]|null $length = null) $closure */
        return $closure;
    }

    /**
     * Swap multiple keywords in a string with other keywords.
     * @return \Closure(array<string, string> $map, string $subject): string
     */
    static function swap(): \Closure
    {
        $closure = _Str::__asClosure('swap');
        /** @var \Closure(array<string, string> $map, string $subject): string $closure */
        return $closure;
    }

    /**
     * Take the first or last {$limit} characters of a string.
     * @return \Closure(string $string, int $limit): string
     */
    static function take(): \Closure
    {
        $closure = _Str::__asClosure('take');
        /** @var \Closure(string $string, int $limit): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Convert the given string to proper case.
     * @ext mbstring
     * @return \Closure(string $value): string
     */
    static function title(): \Closure
    {
        $closure = _Str::__asClosure('title');
        /** @var \Closure(string $value): string $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Converts a string to array using the first found separator from the provided list.
     * @return \Closure(string $string, string[] $separators = [',', '-', '|', ';', ':', '/', '\\']): array
     */
    static function toArray(): \Closure
    {
        $closure = _Str::__asClosure('toArray');
        /** @var \Closure(string $string, string[] $separators = [',', '-', '|', ';', ':', '/', '\\']): array $closure */
        return $closure;
    }

    /**
     * @deprecated removed
     * @ext mbstring
     * @template T1 of array{nextChunkSize?:int,substrEncoding?:string}
     * @return \Closure(): \Closure(string &$string, int $chunk, T1 $opts):\Generator<array{ iteration:int, countChunks:float, startPos:int, prevChunk:string|null, nextChunk:string, opts:T1 },string>
     */
    static function toCharsGenerator(): \Closure
    {
        $closure = _Str::__asClosure('toCharsGenerator');
        /** @var \Closure(): \Closure(string &$string, int $chunk, T1 $opts):\Generator<array{ iteration:int, countChunks:float, startPos:int, prevChunk:string|null, nextChunk:string, opts:T1 },string> $closure */
        return $closure;
    }

    /**
     * Convert the given value to a string or return the given fallback on failure.
     * @return \Closure($value, string $fallback): string
     */
    static function toStringOr(): \Closure
    {
        $closure = _Str::__asClosure('toStringOr');
        /** @var \Closure($value, string $fallback): string $closure */
        return $closure;
    }

    /**
     * Translate a PHP_URL_# constant to the named array keys PHP uses. | analog wp func "_wp_translate_php_url_constant_to_key"
     * @since 4.7.0
     * 
     * @link https://www.php.net/manual/en/url.constants.php
     * @return \Closure(\PHP_URL_* $constant): string
     */
    static function translatePhpUrlConstantToKey(): \Closure
    {
        $closure = _Str::__asClosure('translatePhpUrlConstantToKey');
        /** @var \Closure(\PHP_URL_* $constant): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Remove all whitespace from both ends of a string.
     * @return \Closure(string $value, string|null $charlist = null): string
     */
    static function trim(): \Closure
    {
        $closure = _Str::__asClosure('trim');
        /** @var \Closure(string $value, string|null $charlist = null): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Make a string's first character uppercase.
     * @return \Closure(string $string): string
     */
    static function ucfirst(): \Closure
    {
        $closure = _Str::__asClosure('ucfirst');
        /** @var \Closure(string $string): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Split a string into pieces by uppercase characters.
     * @return \Closure(string $string): array
     */
    static function ucsplit(): \Closure
    {
        $closure = _Str::__asClosure('ucsplit');
        /** @var \Closure(string $string): array $closure */
        return $closure;
    }

    /**
     * Converts line endings to \n used on Unix-like systems.
     * Line endings are: \n, \r, \r\n, U+2028 line separator, U+2029 paragraph separator.
     * @return \Closure(string $s, string $replacement = "\n"): string
     */
    static function unixNewLines(): \Closure
    {
        $closure = _Str::__asClosure('unixNewLines');
        /** @var \Closure(string $s, string $replacement = "\n"): string $closure */
        return $closure;
    }

    /**
     * Unwrap the string with the given strings.
     * @return \Closure(string $value, string $before, ?string $after = null): string
     */
    static function unwrap(): \Closure
    {
        $closure = _Str::__asClosure('unwrap');
        /** @var \Closure(string $value, string $before, ?string $after = null): string $closure */
        return $closure;
    }

    /**
     * @deprecated LarStr
     * Convert the given string to upper-case.
     * 
     * @ext mbstring
     * @return \Closure(string $value, ?string $encoding = 'UTF-8'): string
     */
    static function upper(): \Closure
    {
        $closure = _Str::__asClosure('upper');
        /** @var \Closure(string $value, ?string $encoding = 'UTF-8'): string $closure */
        return $closure;
    }

    /**
     * Get the number of words a string contains.
     * @return \Closure(string $string, ?string $characters = null): int
     */
    static function wordCount(): \Closure
    {
        $closure = _Str::__asClosure('wordCount');
        /** @var \Closure(string $string, ?string $characters = null): int $closure */
        return $closure;
    }

    /**
     * @deprecated use LarStr
     * Wrap a string to a given number of characters.
     * @return \Closure(string $string, int $characters = 75, string $break = "\n", bool $cut_long_words = false): string
     */
    static function wordWrap(): \Closure
    {
        $closure = _Str::__asClosure('wordWrap');
        /** @var \Closure(string $string, int $characters = 75, string $break = "\n", bool $cut_long_words = false): string $closure */
        return $closure;
    }

    /**
     * Limit the number of words in a string.
     * @return \Closure(string $value, int $words = 100, string $end = '...'): string
     */
    static function words(): \Closure
    {
        $closure = _Str::__asClosure('words');
        /** @var \Closure(string $value, int $words = 100, string $end = '...'): string $closure */
        return $closure;
    }

    /**
     * Wrap the string with the given strings.
     * @return \Closure(string $value, string $before, ?string $after = null): string
     */
    static function wrap(): \Closure
    {
        $closure = _Str::__asClosure('wrap');
        /** @var \Closure(string $value, string $before, ?string $after = null): string $closure */
        return $closure;
    }

}