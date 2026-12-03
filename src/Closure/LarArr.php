<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\LarArr as _LarArr;

/**
 * Generated typed closure accessors for \Inilim\Tool\LarArr.
 */
final class LarArr
{
    /**
     * Get an array item from an array using "dot" notation.
     * 
     * 
     * @throws \InvalidArgumentException
     * @return \Closure(ArrayAccess|array $array, string|int|null $key, ?array $default = null)
     */
    static function _array(): \Closure
    {
        $closure = _LarArr::__asClosure('_array');
        /** @var \Closure(ArrayAccess|array $array, string|int|null $key, ?array $default = null) $closure */
        return $closure;
    }

    /**
     * Determine whether the given value is array accessible.
     * @return \Closure($value): bool
     */
    static function accessible(): \Closure
    {
        $closure = _LarArr::__asClosure('accessible');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * Add an element to an array using "dot" notation if it doesn't exist.
     * @return \Closure(array $array, string|int|float $key, mixed $value)
     */
    static function add(): \Closure
    {
        $closure = _LarArr::__asClosure('add');
        /** @var \Closure(array $array, string|int|float $key, mixed $value) $closure */
        return $closure;
    }

    /**
     * Determine whether the given value is arrayable.
     * @return \Closure(mixed $value)
     */
    static function arrayable(): \Closure
    {
        $closure = _LarArr::__asClosure('arrayable');
        /** @var \Closure(mixed $value) $closure */
        return $closure;
    }

    /**
     * Get a boolean item from an array using "dot" notation.
     * 
     * @throws \InvalidArgumentException
     * @return \Closure(ArrayAccess|array $array, $key, ?bool $default = null): bool
     */
    static function boolean(): \Closure
    {
        $closure = _LarArr::__asClosure('boolean');
        /** @var \Closure(ArrayAccess|array $array, $key, ?bool $default = null): bool $closure */
        return $closure;
    }

    /**
     * Collapse an array of arrays into a single array.
     * @return \Closure(iterable $array)
     */
    static function collapse(): \Closure
    {
        $closure = _LarArr::__asClosure('collapse');
        /** @var \Closure(iterable $array) $closure */
        return $closure;
    }

    /**
     * Cross join the given arrays, returning all possible permutations.
     * @return \Closure(iterable<TValue> ...$arrays)
     */
    static function crossJoin(): \Closure
    {
        $closure = _LarArr::__asClosure('crossJoin');
        /** @var \Closure(iterable<TValue> ...$arrays) $closure */
        return $closure;
    }

    /**
     * Divide an array into two arrays. One with keys and the other with values.
     * @template TKey of array-key
     * @return \Closure(array<TKey, TValue> $array)
     */
    static function divide(): \Closure
    {
        $closure = _LarArr::__asClosure('divide');
        /** @var \Closure(array<TKey, TValue> $array) $closure */
        return $closure;
    }

    /**
     * Flatten a multi-dimensional associative array with dots.
     * @return \Closure(iterable $array, string $prepend = '', int $depth = \INF)
     */
    static function dot(): \Closure
    {
        $closure = _LarArr::__asClosure('dot');
        /** @var \Closure(iterable $array, string $prepend = '', int $depth = \INF) $closure */
        return $closure;
    }

    /**
     * Determine if all items pass the given truth test.
     * @return \Closure(iterable $array, (callable(mixed, array-key): bool) $callback)
     */
    static function every(): \Closure
    {
        $closure = _LarArr::__asClosure('every');
        /** @var \Closure(iterable $array, (callable(mixed, array-key): bool) $callback) $closure */
        return $closure;
    }

    /**
     * Get all of the given array except for a specified array of keys.
     * @return \Closure(array $array, array|string|int|float $keys)
     */
    static function except(): \Closure
    {
        $closure = _LarArr::__asClosure('except');
        /** @var \Closure(array $array, array|string|int|float $keys) $closure */
        return $closure;
    }

    /**
     * Get all of the given array except for a specified array of values.
     * @return \Closure(array $array, mixed $values, bool $strict = false)
     */
    static function exceptValues(): \Closure
    {
        $closure = _LarArr::__asClosure('exceptValues');
        /** @var \Closure(array $array, mixed $values, bool $strict = false) $closure */
        return $closure;
    }

    /**
     * Determine if the given key exists in the provided array.
     * @return \Closure(\ArrayAccess|array $array, string|int|float $key)
     */
    static function exists(): \Closure
    {
        $closure = _LarArr::__asClosure('exists');
        /** @var \Closure(\ArrayAccess|array $array, string|int|float $key) $closure */
        return $closure;
    }

    /**
     * Return the first element in an array passing a given truth test.
     * @template TKey
     * @template TValue
     * @return \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TFirstDefault|(\Closure(): TFirstDefault) $default = null)
     */
    static function first(): \Closure
    {
        $closure = _LarArr::__asClosure('first');
        /** @var \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TFirstDefault|(\Closure(): TFirstDefault) $default = null) $closure */
        return $closure;
    }

    /**
     * Flatten a multi-dimensional array into a single level.
     * @return \Closure(iterable $array, int $depth = \INF)
     */
    static function flatten(): \Closure
    {
        $closure = _LarArr::__asClosure('flatten');
        /** @var \Closure(iterable $array, int $depth = \INF) $closure */
        return $closure;
    }

    /**
     * Get a float item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(ArrayAccess|array $array, string|int|null $key, ?float $default = null): float
     */
    static function float(): \Closure
    {
        $closure = _LarArr::__asClosure('float');
        /** @var \Closure(ArrayAccess|array $array, string|int|null $key, ?float $default = null): float $closure */
        return $closure;
    }

    /**
     * Remove one or many array items from a given array using "dot" notation.
     * @return \Closure(): \Closure
     */
    static function forget(): \Closure
    {
        $closure = _LarArr::__asClosure('forget');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Get the underlying array of items from the given argument.
     * 
     * 
     * 
     * @throws \InvalidArgumentException
     * @template TKey of array-key = array-key
     * @return \Closure(array<TKey, TValue>|\WeakMap<object, TValue>|\Traversable<TKey, TValue>|\JsonSerializable|object $items)
     */
    static function from(): \Closure
    {
        $closure = _LarArr::__asClosure('from');
        /** @var \Closure(array<TKey, TValue>|\WeakMap<object, TValue>|\Traversable<TKey, TValue>|\JsonSerializable|object $items) $closure */
        return $closure;
    }

    /**
     * Get an item from an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, mixed $default = null)
     */
    static function get(): \Closure
    {
        $closure = _LarArr::__asClosure('get');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, mixed $default = null) $closure */
        return $closure;
    }

    /**
     * Check if an item or items exist in an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, string|array $keys)
     */
    static function has(): \Closure
    {
        $closure = _LarArr::__asClosure('has');
        /** @var \Closure(\ArrayAccess|array $array, string|array $keys) $closure */
        return $closure;
    }

    /**
     * Determine if all keys exist in an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, string|array $keys)
     */
    static function hasAll(): \Closure
    {
        $closure = _LarArr::__asClosure('hasAll');
        /** @var \Closure(\ArrayAccess|array $array, string|array $keys) $closure */
        return $closure;
    }

    /**
     * Determine if any of the keys exist in an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, string|array $keys)
     */
    static function hasAny(): \Closure
    {
        $closure = _LarArr::__asClosure('hasAny');
        /** @var \Closure(\ArrayAccess|array $array, string|array $keys) $closure */
        return $closure;
    }

    /**
     * Get an integer item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(ArrayAccess|array $array, string|int|null $key, ?int $default = null): int
     */
    static function integer(): \Closure
    {
        $closure = _LarArr::__asClosure('integer');
        /** @var \Closure(ArrayAccess|array $array, string|int|null $key, ?int $default = null): int $closure */
        return $closure;
    }

    /**
     * Determines if an array is associative.
     * 
     * An array is "associative" if it doesn't have sequential numerical keys beginning with zero.
     * @return \Closure(array $array)
     */
    static function isAssoc(): \Closure
    {
        $closure = _LarArr::__asClosure('isAssoc');
        /** @var \Closure(array $array) $closure */
        return $closure;
    }

    /**
     * Determines if an array is a list.
     * 
     * An array is a "list" if all array keys are sequential integers starting from 0 with no gaps in between.
     * @return \Closure(array $array)
     */
    static function isList(): \Closure
    {
        $closure = _LarArr::__asClosure('isList');
        /** @var \Closure(array $array) $closure */
        return $closure;
    }

    /**
     * Join all items using a string. The final items can use a separate glue string.
     * @return \Closure(array $array, string $glue, string $finalGlue = '')
     */
    static function join(): \Closure
    {
        $closure = _LarArr::__asClosure('join');
        /** @var \Closure(array $array, string $glue, string $finalGlue = '') $closure */
        return $closure;
    }

    /**
     * Return the last element in an array passing a given truth test.
     * @template TKey
     * @template TValue
     * @return \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TLastDefault|(\Closure(): TLastDefault) $default = null)
     */
    static function last(): \Closure
    {
        $closure = _LarArr::__asClosure('last');
        /** @var \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TLastDefault|(\Closure(): TLastDefault) $default = null) $closure */
        return $closure;
    }

    /**
     * Run a map over each of the items in the array.
     * @return \Closure(array $array, callable $callback)
     */
    static function map(): \Closure
    {
        $closure = _LarArr::__asClosure('map');
        /** @var \Closure(array $array, callable $callback) $closure */
        return $closure;
    }

    /**
     * Run a map over each nested chunk of items.
     * @template TKey
     * @return \Closure(array<TKey, array> $array, callable(mixed...): TValue $callback)
     */
    static function mapSpread(): \Closure
    {
        $closure = _LarArr::__asClosure('mapSpread');
        /** @var \Closure(array<TKey, array> $array, callable(mixed...): TValue $callback) $closure */
        return $closure;
    }

    /**
     * Run an associative map over each of the items.
     * 
     * The callback should return an associative array with a single key/value pair.
     * @template TKey
     * @template TValue
     * @template TMapWithKeysKey of array-key
     * @return \Closure(array<TKey, TValue> $array, callable(TValue, TKey): array<TMapWithKeysKey, TMapWithKeysValue> $callback)
     */
    static function mapWithKeys(): \Closure
    {
        $closure = _LarArr::__asClosure('mapWithKeys');
        /** @var \Closure(array<TKey, TValue> $array, callable(TValue, TKey): array<TMapWithKeysKey, TMapWithKeysValue> $callback) $closure */
        return $closure;
    }

    /**
     * Get a subset of the items from the given array.
     * @return \Closure(array $array, array|string $keys)
     */
    static function only(): \Closure
    {
        $closure = _LarArr::__asClosure('only');
        /** @var \Closure(array $array, array|string $keys) $closure */
        return $closure;
    }

    /**
     * Get a subset of the items from the given array by value.
     * @return \Closure(array $array, mixed $values, bool $strict = false)
     */
    static function onlyValues(): \Closure
    {
        $closure = _LarArr::__asClosure('onlyValues');
        /** @var \Closure(array $array, mixed $values, bool $strict = false) $closure */
        return $closure;
    }

    /**
     * Partition the array into two arrays using the given callback.
     * @template TKey of array-key
     * @return \Closure(iterable<TKey, TValue> $array, callable(TValue, TKey): bool $callback)
     */
    static function partition(): \Closure
    {
        $closure = _LarArr::__asClosure('partition');
        /** @var \Closure(iterable<TKey, TValue> $array, callable(TValue, TKey): bool $callback) $closure */
        return $closure;
    }

    /**
     * Pluck an array of values from an array.
     * @return \Closure(iterable $array, string|array|int|\Closure|null $value, string|array|\Closure|null $key = null)
     */
    static function pluck(): \Closure
    {
        $closure = _LarArr::__asClosure('pluck');
        /** @var \Closure(iterable $array, string|array|int|\Closure|null $value, string|array|\Closure|null $key = null) $closure */
        return $closure;
    }

    /**
     * Push an item onto the beginning of an array.
     * @return \Closure(array $array, mixed $value, mixed $key = null)
     */
    static function prepend(): \Closure
    {
        $closure = _LarArr::__asClosure('prepend');
        /** @var \Closure(array $array, mixed $value, mixed $key = null) $closure */
        return $closure;
    }

    /**
     * Prepend the key names of an associative array.
     * @return \Closure(array<TValue> $array, string $prependWith)
     */
    static function prependKeysWith(): \Closure
    {
        $closure = _LarArr::__asClosure('prependKeysWith');
        /** @var \Closure(array<TValue> $array, string $prependWith) $closure */
        return $closure;
    }

    /**
     * Get a value from the array, and remove it.
     * @return \Closure(): \Closure
     */
    static function pull(): \Closure
    {
        $closure = _LarArr::__asClosure('pull');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Push an item into an array using "dot" notation.
     * @return \Closure(): \Closure
     */
    static function push(): \Closure
    {
        $closure = _LarArr::__asClosure('push');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Convert the array into a query string.
     * @return \Closure(array $array)
     */
    static function query(): \Closure
    {
        $closure = _LarArr::__asClosure('query');
        /** @var \Closure(array $array) $closure */
        return $closure;
    }

    /**
     * Filter the array using the negation of the given callback.
     * @template TKey of array-key
     * @return \Closure(array<TKey, TValue> $array, callable(TValue, TKey): bool $callback)
     */
    static function reject(): \Closure
    {
        $closure = _LarArr::__asClosure('reject');
        /** @var \Closure(array<TKey, TValue> $array, callable(TValue, TKey): bool $callback) $closure */
        return $closure;
    }

    /**
     * Select an array of values from an array.
     * @return \Closure(array $array, array|string $keys)
     */
    static function select(): \Closure
    {
        $closure = _LarArr::__asClosure('select');
        /** @var \Closure(array $array, array|string $keys) $closure */
        return $closure;
    }

    /**
     * Set an array item to a given value using "dot" notation.
     * 
     * If no key is given to the method, the entire array will be replaced.
     * @return \Closure(): \Closure
     */
    static function set(): \Closure
    {
        $closure = _LarArr::__asClosure('set');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Get the first item in the array, but only if exactly one item exists. Otherwise, throw an exception.
     * 
     * 
     * @throws \InvalidArgumentException
     * @return \Closure(array $array, ?callable $callback = null)
     */
    static function sole(): \Closure
    {
        $closure = _LarArr::__asClosure('sole');
        /** @var \Closure(array $array, ?callable $callback = null) $closure */
        return $closure;
    }

    /**
     * Determine if some items pass the given truth test.
     * @return \Closure(iterable $array, (callable(mixed, array-key): bool) $callback)
     */
    static function some(): \Closure
    {
        $closure = _LarArr::__asClosure('some');
        /** @var \Closure(iterable $array, (callable(mixed, array-key): bool) $callback) $closure */
        return $closure;
    }

    /**
     * Recursively sort an array by keys and values.
     * @template TKey of array-key
     * @return \Closure(array<TKey, TValue> $array, int-mask-of<SORT_REGULAR|SORT_NUMERIC|SORT_STRING|SORT_LOCALE_STRING|SORT_NATURAL|SORT_FLAG_CASE> $options = \SORT_REGULAR, bool $descending = false)
     */
    static function sortRecursive(): \Closure
    {
        $closure = _LarArr::__asClosure('sortRecursive');
        /** @var \Closure(array<TKey, TValue> $array, int-mask-of<SORT_REGULAR|SORT_NUMERIC|SORT_STRING|SORT_LOCALE_STRING|SORT_NATURAL|SORT_FLAG_CASE> $options = \SORT_REGULAR, bool $descending = false) $closure */
        return $closure;
    }

    /**
     * Recursively sort an array by keys and values in descending order.
     * @template TKey of array-key
     * @return \Closure(array<TKey, TValue> $array, int $options = \SORT_REGULAR)
     */
    static function sortRecursiveDesc(): \Closure
    {
        $closure = _LarArr::__asClosure('sortRecursiveDesc');
        /** @var \Closure(array<TKey, TValue> $array, int $options = \SORT_REGULAR) $closure */
        return $closure;
    }

    /**
     * Get a string item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(ArrayAccess|array $array, string|int|null $key, ?string $default = null): string
     */
    static function string(): \Closure
    {
        $closure = _LarArr::__asClosure('string');
        /** @var \Closure(ArrayAccess|array $array, string|int|null $key, ?string $default = null): string $closure */
        return $closure;
    }

    /**
     * Take the first or last {$limit} items from an array.
     * @return \Closure(array $array, int $limit)
     */
    static function take(): \Closure
    {
        $closure = _LarArr::__asClosure('take');
        /** @var \Closure(array $array, int $limit) $closure */
        return $closure;
    }

    /**
     * Conditionally compile classes from an array into a CSS class list.
     * @return \Closure(array<string, bool>|array<int, string|int>|string $array)
     */
    static function toCssClasses(): \Closure
    {
        $closure = _LarArr::__asClosure('toCssClasses');
        /** @var \Closure(array<string, bool>|array<int, string|int>|string $array) $closure */
        return $closure;
    }

    /**
     * Conditionally compile styles from an array into a style list.
     * @return \Closure(array<string, bool>|array<int, string|int>|string $array)
     */
    static function toCssStyles(): \Closure
    {
        $closure = _LarArr::__asClosure('toCssStyles');
        /** @var \Closure(array<string, bool>|array<int, string|int>|string $array) $closure */
        return $closure;
    }

    /**
     * Convert a flatten "dot" notation array into an expanded array.
     * @return \Closure(iterable $array)
     */
    static function undot(): \Closure
    {
        $closure = _LarArr::__asClosure('undot');
        /** @var \Closure(iterable $array) $closure */
        return $closure;
    }

    /**
     * Filter the array using the given callback.
     * @template TKey of array-key
     * @return \Closure(array<TKey, TValue> $array, callable(TValue, TKey): bool $callback)
     */
    static function where(): \Closure
    {
        $closure = _LarArr::__asClosure('where');
        /** @var \Closure(array<TKey, TValue> $array, callable(TValue, TKey): bool $callback) $closure */
        return $closure;
    }

    /**
     * Filter items where the value is not null.
     * @template TKey of array-key
     * @return \Closure(array<TKey, TValue|null> $array)
     */
    static function whereNotNull(): \Closure
    {
        $closure = _LarArr::__asClosure('whereNotNull');
        /** @var \Closure(array<TKey, TValue|null> $array) $closure */
        return $closure;
    }

    /**
     * If the given value is not an array and not null, wrap it in one.
     * @template TKey of array-key = array-key
     * @return \Closure(array<TKey, TValue>|TValue|null $value)
     */
    static function wrap(): \Closure
    {
        $closure = _LarArr::__asClosure('wrap');
        /** @var \Closure(array<TKey, TValue>|TValue|null $value) $closure */
        return $closure;
    }

}