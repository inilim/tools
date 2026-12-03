<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Integer as _Integer;

/**
 * Generated typed closure accessors for \Inilim\Tool\Integer.
 */
final class Integer
{
    /**
     * Convert the number to its human-readable equivalent.
     * @return \Closure(int|float $number, int $precision = 0, ?int $maxPrecision = null)
     */
    static function abbreviate(): \Closure
    {
        $closure = _Integer::__asClosure('abbreviate');
        /** @var \Closure(int|float $number, int $precision = 0, ?int $maxPrecision = null) $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, numeric-string|int $fromTo, $toFrom): bool
     */
    static function checkBetween(): \Closure
    {
        $closure = _Integer::__asClosure('checkBetween');
        /** @var \Closure(numeric-string|int $num, numeric-string|int $fromTo, $toFrom): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, numeric-string|int $fromTo, $toFrom): bool
     */
    static function checkLenBetween(): \Closure
    {
        $closure = _Integer::__asClosure('checkLenBetween');
        /** @var \Closure(numeric-string|int $num, numeric-string|int $fromTo, $toFrom): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, $max): bool
     */
    static function checkLenMax(): \Closure
    {
        $closure = _Integer::__asClosure('checkLenMax');
        /** @var \Closure(numeric-string|int $num, $max): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, $min): bool
     */
    static function checkLenMin(): \Closure
    {
        $closure = _Integer::__asClosure('checkLenMin');
        /** @var \Closure(numeric-string|int $num, $min): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, $max): bool
     */
    static function checkMax(): \Closure
    {
        $closure = _Integer::__asClosure('checkMax');
        /** @var \Closure(numeric-string|int $num, $max): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, $min): bool
     */
    static function checkMin(): \Closure
    {
        $closure = _Integer::__asClosure('checkMin');
        /** @var \Closure(numeric-string|int $num, $min): bool $closure */
        return $closure;
    }

    /**
     * Clamp the given number between the given minimum and maximum.
     * @return \Closure(int|float $number, int|float $min, int|float $max)
     */
    static function clamp(): \Closure
    {
        $closure = _Integer::__asClosure('clamp');
        /** @var \Closure(int|float $number, int|float $min, int|float $max) $closure */
        return $closure;
    }

    /**
     * Convert the given number to its currency equivalent.
     * @return \Closure(int|float $number, string $in = '', ?string $locale = null, ?int $precision = null)
     */
    static function currency(): \Closure
    {
        $closure = _Integer::__asClosure('currency');
        /** @var \Closure(int|float $number, string $in = '', ?string $locale = null, ?int $precision = null) $closure */
        return $closure;
    }

    /**
     * Get the default currency.
     * @return \Closure(): string
     */
    static function defaultCurrency(): \Closure
    {
        $closure = _Integer::__asClosure('defaultCurrency');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * Get the default locale.
     * @return \Closure(): string
     */
    static function defaultLocale(): \Closure
    {
        $closure = _Integer::__asClosure('defaultLocale');
        /** @var \Closure(): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num1, $num2): bool
     */
    static function equals(): \Closure
    {
        $closure = _Integer::__asClosure('equals');
        /** @var \Closure(numeric-string|int $num1, $num2): bool $closure */
        return $closure;
    }

    /**
     * Convert the given number to its file size equivalent.
     * @return \Closure(int|float $bytes, int $precision = 0, ?int $maxPrecision = null, bool $useBinaryPrefix = false)
     */
    static function fileSize(): \Closure
    {
        $closure = _Integer::__asClosure('fileSize');
        /** @var \Closure(int|float $bytes, int $precision = 0, ?int $maxPrecision = null, bool $useBinaryPrefix = false) $closure */
        return $closure;
    }

    /**
     * Convert the number to its human-readable equivalent.
     * @return \Closure(int|float $number, int $precision = 0, ?int $maxPrecision = null, bool $abbreviate = false)
     */
    static function forHumans(): \Closure
    {
        $closure = _Integer::__asClosure('forHumans');
        /** @var \Closure(int|float $number, int $precision = 0, ?int $maxPrecision = null, bool $abbreviate = false) $closure */
        return $closure;
    }

    /**
     * Format the given number according to the current locale.
     * 
     * 
     * @ext intl
     * @return \Closure(int|float $number, int|null $precision = null, int|null $maxPrecision = null, string|null $locale = null)
     */
    static function format(): \Closure
    {
        $closure = _Integer::__asClosure('format');
        /** @var \Closure(int|float $number, int|null $precision = null, int|null $maxPrecision = null, string|null $locale = null) $closure */
        return $closure;
    }

    /**
     * @return \Closure(): int
     */
    static function getCurLenMaxInt(): \Closure
    {
        $closure = _Integer::__asClosure('getCurLenMaxInt');
        /** @var \Closure(): int $closure */
        return $closure;
    }

    /**
     * @return \Closure(int $length): int
     */
    static function getRandomIntByLength(): \Closure
    {
        $closure = _Integer::__asClosure('getRandomIntByLength');
        /** @var \Closure(int $length): int $closure */
        return $closure;
    }

    /**
     * -9223372036854775808 <> 9223372036854775807
     * @return \Closure($value): bool
     */
    static function isBigInt(): \Closure
    {
        $closure = _Integer::__asClosure('isBigInt');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * 0 <> 18446744073709551615
     * @return \Closure($value): bool
     */
    static function isBigIntUnsigned(): \Closure
    {
        $closure = _Integer::__asClosure('isBigIntUnsigned');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * -2147483648 <> 2147483647
     * @return \Closure($value): bool
     */
    static function isInt(): \Closure
    {
        $closure = _Integer::__asClosure('isInt');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * проверка int для php, 32bit или 64bit
     * может ли значение стать integer без изменений
     * @return \Closure($value): bool
     */
    static function isIntPhp(): \Closure
    {
        $closure = _Integer::__asClosure('isIntPhp');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * проверка int для php, 32bit или 64bit
     * может ли значение стать integer без изменений
     * @return \Closure($value): bool
     */
    static function isIntPhp_m2(): \Closure
    {
        $closure = _Integer::__asClosure('isIntPhp_m2');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * 0 <> 4_294_967_295
     * @return \Closure($value): bool
     */
    static function isIntUnsigned(): \Closure
    {
        $closure = _Integer::__asClosure('isIntUnsigned');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function isMediumInt(): \Closure
    {
        $closure = _Integer::__asClosure('isMediumInt');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function isMediumIntUnsigned(): \Closure
    {
        $closure = _Integer::__asClosure('isMediumIntUnsigned');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($num): bool
     */
    static function isNegative(): \Closure
    {
        $closure = _Integer::__asClosure('isNegative');
        /** @var \Closure($num): bool $closure */
        return $closure;
    }

    /**
     * NOT like \is_numeric()
     * функция не проверяет длину значения, будет true даже с bigint и более.
     * @psalm-assert-if-true string|int $v
     * @phpstan-assert-if-true string|int $v
     * @return \Closure($v): bool
     */
    static function isNumeric(): \Closure
    {
        $closure = _Integer::__asClosure('isNumeric');
        /** @var \Closure($v): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($num): bool
     */
    static function isPositive(): \Closure
    {
        $closure = _Integer::__asClosure('isPositive');
        /** @var \Closure($num): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function isSmallInt(): \Closure
    {
        $closure = _Integer::__asClosure('isSmallInt');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function isSmallIntUnsigned(): \Closure
    {
        $closure = _Integer::__asClosure('isSmallIntUnsigned');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function isTinyInt(): \Closure
    {
        $closure = _Integer::__asClosure('isTinyInt');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($value): bool
     */
    static function isTinyIntUnsigned(): \Closure
    {
        $closure = _Integer::__asClosure('isTinyIntUnsigned');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(numeric-string|int $num, $equal): bool
     */
    static function lenEquals(): \Closure
    {
        $closure = _Integer::__asClosure('lenEquals');
        /** @var \Closure(numeric-string|int $num, $equal): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure($num): int
     */
    static function lenNumeric(): \Closure
    {
        $closure = _Integer::__asClosure('lenNumeric');
        /** @var \Closure($num): int $closure */
        return $closure;
    }

    /**
     * Convert the given number to ordinal form.
     * @return \Closure(int|float $number, ?string $locale = null)
     */
    static function ordinal(): \Closure
    {
        $closure = _Integer::__asClosure('ordinal');
        /** @var \Closure(int|float $number, ?string $locale = null) $closure */
        return $closure;
    }

    /**
     * Split the given number into pairs of min/max values.
     * @return \Closure(int|float $to, int|float $by, int|float $start = 0, int|float $offset = 1): array
     */
    static function pairs(): \Closure
    {
        $closure = _Integer::__asClosure('pairs');
        /** @var \Closure(int|float $to, int|float $by, int|float $start = 0, int|float $offset = 1): array $closure */
        return $closure;
    }

    /**
     * Convert the given number to its percentage equivalent.
     * @return \Closure(int|float $number, int $precision = 0, ?int $maxPrecision = null, ?string $locale = null)
     */
    static function percentage(): \Closure
    {
        $closure = _Integer::__asClosure('percentage');
        /** @var \Closure(int|float $number, int $precision = 0, ?int $maxPrecision = null, ?string $locale = null) $closure */
        return $closure;
    }

    /**
     * Spell out the given number in the given locale.
     * @return \Closure(int|float $number, string|null $locale = null, int|null $after = null, int|null $until = null)
     */
    static function spell(): \Closure
    {
        $closure = _Integer::__asClosure('spell');
        /** @var \Closure(int|float $number, string|null $locale = null, int|null $after = null, int|null $until = null) $closure */
        return $closure;
    }

    /**
     * Spell out the given number in the given locale in ordinal form.
     * @return \Closure(int|float $number, ?string $locale = null)
     */
    static function spellOrdinal(): \Closure
    {
        $closure = _Integer::__asClosure('spellOrdinal');
        /** @var \Closure(int|float $number, ?string $locale = null) $closure */
        return $closure;
    }

    /**
     * like str_decrement only with support for negative numbers
     * @author inilim
     * @throws \InvalidArgumentException
     * @return \Closure(string $value): string
     */
    static function strDecrement(): \Closure
    {
        $closure = _Integer::__asClosure('strDecrement');
        /** @var \Closure(string $value): string $closure */
        return $closure;
    }

    /**
     * Remove any trailing zero digits after the decimal point of the given number.
     * @return \Closure(int|float $number)
     */
    static function trim(): \Closure
    {
        $closure = _Integer::__asClosure('trim');
        /** @var \Closure(int|float $number) $closure */
        return $closure;
    }

    /**
     * Set the default currency.
     * @return \Closure(string $currency)
     */
    static function useCurrency(): \Closure
    {
        $closure = _Integer::__asClosure('useCurrency');
        /** @var \Closure(string $currency) $closure */
        return $closure;
    }

    /**
     * Set the default locale.
     * @return \Closure(string $locale)
     */
    static function useLocale(): \Closure
    {
        $closure = _Integer::__asClosure('useLocale');
        /** @var \Closure(string $locale) $closure */
        return $closure;
    }

    /**
     * Execute the given callback using the given currency.
     * @return \Closure(string $currency, callable $callback)
     */
    static function withCurrency(): \Closure
    {
        $closure = _Integer::__asClosure('withCurrency');
        /** @var \Closure(string $currency, callable $callback) $closure */
        return $closure;
    }

    /**
     * Execute the given callback using the given locale.
     * @return \Closure(string $locale, callable $callback)
     */
    static function withLocale(): \Closure
    {
        $closure = _Integer::__asClosure('withLocale');
        /** @var \Closure(string $locale, callable $callback) $closure */
        return $closure;
    }

}