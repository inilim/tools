<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Arr as _Arr;

/**
 * Generated typed closure accessors for \Inilim\Tool\Arr.
 */
final class Arr
{
    /**
     * @author laravel
     * Get an array item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, ?array $default = null): array
     */
    static function _array(): \Closure
    {
        $closure = _Arr::__asClosure('_array');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, ?array $default = null): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @todo to Check
     * @author Laravel
     * Determine whether the given value is array accessible.
     * @return \Closure($value): bool
     */
    static function accessible(): \Closure
    {
        $closure = _Arr::__asClosure('accessible');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Add an element to an array using "dot" notation if it doesn't exist.
     * @template T of array
     * @return \Closure(T $array, string|int|float $key, mixed $value)
     */
    static function add(): \Closure
    {
        $closure = _Arr::__asClosure('add');
        /** @var \Closure(T $array, string|int|float $key, mixed $value) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Determine whether the given value is arrayable.
     * @return \Closure($value): bool
     */
    static function arrayable(): \Closure
    {
        $closure = _Arr::__asClosure('arrayable');
        /** @var \Closure($value): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Get a boolean item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, ?bool $default = null): bool
     */
    static function boolean(): \Closure
    {
        $closure = _Arr::__asClosure('boolean');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, ?bool $default = null): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Collapse an array of arrays into a single array.
     * @return \Closure(iterable $array): array
     */
    static function collapse(): \Closure
    {
        $closure = _Arr::__asClosure('collapse');
        /** @var \Closure(iterable $array): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(array $a, array $b, array ...$arrays): bool
     */
    static function compareValues(): \Closure
    {
        $closure = _Arr::__asClosure('compareValues');
        /** @var \Closure(array $a, array $b, array ...$arrays): bool $closure */
        return $closure;
    }

    /**
     * @author Laravel
     * Determine if the collection contains exactly one item. If a callback is provided, determine if exactly one item matches the condition.
     * @return \Closure(array $array, ?callable $callable = null): bool
     */
    static function containsOneItem(): \Closure
    {
        $closure = _Arr::__asClosure('containsOneItem');
        /** @var \Closure(array $array, ?callable $callable = null): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Cross join the given arrays, returning all possible permutations.
     * @return \Closure(iterable ...$arrays)
     */
    static function crossJoin(): \Closure
    {
        $closure = _Arr::__asClosure('crossJoin');
        /** @var \Closure(iterable ...$arrays) $closure */
        return $closure;
    }

    /**
     * @deprecated use Lar::***
     * @author Laravel
     * Fill in data where it's missing.
     * @template T of array|object
     * @return \Closure(): \Closure
     */
    static function dataFill(): \Closure
    {
        $closure = _Arr::__asClosure('dataFill');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use Lar::***
     * @author Laravel
     * Get an item from an array or object using "dot" notation.
     * @return \Closure(array|object $target, string|array|int|null $key, mixed $default = null)
     */
    static function dataGet(): \Closure
    {
        $closure = _Arr::__asClosure('dataGet');
        /** @var \Closure(array|object $target, string|array|int|null $key, mixed $default = null) $closure */
        return $closure;
    }

    /**
     * alternate dataGet
     * @author inilim
     * @return \Closure(array|object $target, string|array|int|null $key, mixed $default = null)
     */
    static function dataGetV2(): \Closure
    {
        $closure = _Arr::__asClosure('dataGetV2');
        /** @var \Closure(array|object $target, string|array|int|null $key, mixed $default = null) $closure */
        return $closure;
    }

    /**
     * @deprecated use Lar::***
     * @author Laravel
     * Set an item on an array or object using dot notation.
     * @template T of array|object
     * @return \Closure(): \Closure
     */
    static function dataSet(): \Closure
    {
        $closure = _Arr::__asClosure('dataSet');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Divide an array into two arrays. One with keys and the other with values.
     * @template K
     * @template V
     * @return \Closure(array<K,V> $array): array
     */
    static function divide(): \Closure
    {
        $closure = _Arr::__asClosure('divide');
        /** @var \Closure(array<K,V> $array): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Flatten a multi-dimensional associative array with dots.
     * @return \Closure(iterable $array, string $prepend = '', string $separator = '.'): array
     */
    static function dot(): \Closure
    {
        $closure = _Arr::__asClosure('dot');
        /** @var \Closure(iterable $array, string $prepend = '', string $separator = '.'): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(iterable $array, string $prepend = ''): array
     */
    static function dotKeys(): \Closure
    {
        $closure = _Arr::__asClosure('dotKeys');
        /** @var \Closure(iterable $array, string $prepend = ''): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * получаем ключи dot notation по паттерну |
     * key.*.key....
     * @return \Closure(iterable $target, string $dotPattern): array
     */
    static function dotKeysByPattern(): \Closure
    {
        $closure = _Arr::__asClosure('dotKeysByPattern');
        /** @var \Closure(iterable $target, string $dotPattern): array $closure */
        return $closure;
    }

    /**
     * Execute a callback over each item.
     * @template V
     * @template K
     * @return \Closure(\ArrayAccess<K,V>|array<K,V> $array, callable(V,K):mixed $callback)
     */
    static function each(): \Closure
    {
        $closure = _Arr::__asClosure('each');
        /** @var \Closure(\ArrayAccess<K,V>|array<K,V> $array, callable(V,K):mixed $callback) $closure */
        return $closure;
    }

    /**
     * @author Laravel
     * Execute a callback over each nested chunk of items.
     * @return \Closure(array $array, callable(...mixed):mixed $callback)
     */
    static function eachSpread(): \Closure
    {
        $closure = _Arr::__asClosure('eachSpread');
        /** @var \Closure(array $array, callable(...mixed):mixed $callback) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Get all of the given array except for a specified array of keys.
     * @template T of array
     * @return \Closure(T $array, (string|int)[]|string|int $keys): array
     */
    static function except(): \Closure
    {
        $closure = _Arr::__asClosure('except');
        /** @var \Closure(T $array, (string|int)[]|string|int $keys): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(array $array, (string|int)[]|string|int $keys, int $depth = 1): array
     */
    static function exceptNestedArray(): \Closure
    {
        $closure = _Arr::__asClosure('exceptNestedArray');
        /** @var \Closure(array $array, (string|int)[]|string|int $keys, int $depth = 1): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Determine if the given key exists in the provided array.
     * @return \Closure(\ArrayAccess|array $array, $key): bool
     */
    static function exists(): \Closure
    {
        $closure = _Arr::__asClosure('exists');
        /** @var \Closure(\ArrayAccess|array $array, $key): bool $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(): \Closure
     */
    static function fillByRef(): \Closure
    {
        $closure = _Arr::__asClosure('fillByRef');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(): \Closure
     */
    static function fillKeysByRef(): \Closure
    {
        $closure = _Arr::__asClosure('fillKeysByRef');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Return the first element in an array passing a given truth test.
     * @template TKey
     * @template TValue
     * @return \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TFirstDefault|(\Closure(): TFirstDefault) $default = null)
     */
    static function first(): \Closure
    {
        $closure = _Arr::__asClosure('first');
        /** @var \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TFirstDefault|(\Closure(): TFirstDefault) $default = null) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Flatten a multi-dimensional array into a single level.
     * @return \Closure(iterable $array, int $depth = \INF)
     */
    static function flatten(): \Closure
    {
        $closure = _Arr::__asClosure('flatten');
        /** @var \Closure(iterable $array, int $depth = \INF) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Get a float item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, ?float $default = null): float
     */
    static function float(): \Closure
    {
        $closure = _Arr::__asClosure('float');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, ?float $default = null): float $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Remove one or many array items from a given array using "dot" notation.
     * @return \Closure()
     */
    static function forget(): \Closure
    {
        $closure = _Arr::__asClosure('forget');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Get the underlying array of items from the given argument.
     * 
     * 
     * 
     * @throws \InvalidArgumentException
     * @template TKey of array-key = array-key
     * @return \Closure(array<TKey, TValue>|\WeakMap<object, TValue>|\Traversable<TKey, TValue>|\JsonSerializable|object $items): array
     */
    static function from(): \Closure
    {
        $closure = _Arr::__asClosure('from');
        /** @var \Closure(array<TKey, TValue>|\WeakMap<object, TValue>|\Traversable<TKey, TValue>|\JsonSerializable|object $items): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Get an item from an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, D $default = null)
     */
    static function get(): \Closure
    {
        $closure = _Arr::__asClosure('get');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, D $default = null) $closure */
        return $closure;
    }

    /**
     * @author Laravel
     * @author inilim
     * Results array of items from Collection or Arrayable.
     * @return \Closure(mixed $items): array
     */
    static function getArrayableItems(): \Closure
    {
        $closure = _Arr::__asClosure('getArrayableItems');
        /** @var \Closure(mixed $items): array $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * Returns zero-indexed position of given array key. Returns null if key is not found.
     * @return \Closure(array $array, string|int $key)
     */
    static function getKeyOffset(): \Closure
    {
        $closure = _Arr::__asClosure('getKeyOffset');
        /** @var \Closure(array $array, string|int $key) $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * 
     * Returns reference to array item. If the index does not exist, new one is created with value null.
     * @throws \InvalidArgumentException if traversed item is not an array
     * @template T
     * @return \Closure(): \Closure(array<T>,array-key|array-key[]):?T
     */
    static function getRef(): \Closure
    {
        $closure = _Arr::__asClosure('getRef');
        /** @var \Closure(): \Closure(array<T>,array-key|array-key[]):?T $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Check if an item or items exist in an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, $keys): bool
     */
    static function has(): \Closure
    {
        $closure = _Arr::__asClosure('has');
        /** @var \Closure(\ArrayAccess|array $array, $keys): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Determine if all keys exist in an array using "dot" notation.
     * @return \Closure(\ArrayAccess|mixed[] $array, $keys): bool
     */
    static function hasAll(): \Closure
    {
        $closure = _Arr::__asClosure('hasAll');
        /** @var \Closure(\ArrayAccess|mixed[] $array, $keys): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Determine if any of the keys exist in an array using "dot" notation.
     * @return \Closure(\ArrayAccess|array $array, $keys): bool
     */
    static function hasAny(): \Closure
    {
        $closure = _Arr::__asClosure('hasAny');
        /** @var \Closure(\ArrayAccess|array $array, $keys): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(array $array, $values, bool $strict = false): bool
     */
    static function hasValue(): \Closure
    {
        $closure = _Arr::__asClosure('hasValue');
        /** @var \Closure(array $array, $values, bool $strict = false): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(array $array, $values, bool $strict = false): bool
     */
    static function hasValueAny(): \Closure
    {
        $closure = _Arr::__asClosure('hasValueAny');
        /** @var \Closure(array $array, $values, bool $strict = false): bool $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Return the first element in an array passing a given truth test.
     * @template TKey
     * @template TValue
     * @template TFirstDefault
     * @return \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TFirstDefault|(\Closure(): TFirstDefault) $default = null)
     */
    static function head(): \Closure
    {
        $closure = _Arr::__asClosure('head');
        /** @var \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TFirstDefault|(\Closure(): TFirstDefault) $default = null) $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * Inserts the contents of the $inserted array into the $array before the $key.
     * If $key is null (or does not exist), it is inserted at the end.
     * @return \Closure(): \Closure
     */
    static function insertAfter(): \Closure
    {
        $closure = _Arr::__asClosure('insertAfter');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * Inserts the contents of the $inserted array into the $array immediately after the $key.
     * If $key is null (or does not exist), it is inserted at the beginning.
     * @return \Closure(): \Closure
     */
    static function insertBefore(): \Closure
    {
        $closure = _Arr::__asClosure('insertBefore');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Get an integer item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, ?int $default = null): int
     */
    static function integer(): \Closure
    {
        $closure = _Arr::__asClosure('integer');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, ?int $default = null): int $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Determines if an array is associative.
     * An array is "associative" if it doesn't have sequential numerical keys beginning with zero.
     * @return \Closure(array $array): bool
     */
    static function isAssoc(): \Closure
    {
        $closure = _Arr::__asClosure('isAssoc');
        /** @var \Closure(array $array): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @return \Closure(array $array): bool
     */
    static function isList(): \Closure
    {
        $closure = _Arr::__asClosure('isList');
        /** @var \Closure(array $array): bool $closure */
        return $closure;
    }

    /**
     * проверка на многомерный массив
     * true - многомерный
     * false - одномерный
     * @return \Closure(array $array): bool
     */
    static function isMultidimensional(): \Closure
    {
        $closure = _Arr::__asClosure('isMultidimensional');
        /** @var \Closure(array $array): bool $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Join all items using a string. The final items can use a separate glue string.
     * @return \Closure(array $array, string $glue, string $finalGlue = ''): string
     */
    static function join(): \Closure
    {
        $closure = _Arr::__asClosure('join');
        /** @var \Closure(array $array, string $glue, string $finalGlue = ''): string $closure */
        return $closure;
    }

    /**
     * @template T of array
     * @return \Closure(T $array): array
     */
    static function keysLower(): \Closure
    {
        $closure = _Arr::__asClosure('keysLower');
        /** @var \Closure(T $array): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(array $array, int $depth = 1): array
     */
    static function keysLowerNestedArray(): \Closure
    {
        $closure = _Arr::__asClosure('keysLowerNestedArray');
        /** @var \Closure(array $array, int $depth = 1): array $closure */
        return $closure;
    }

    /**
     * @template T of array
     * @return \Closure(T $array): array
     */
    static function keysUpper(): \Closure
    {
        $closure = _Arr::__asClosure('keysUpper');
        /** @var \Closure(T $array): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(mixed[] $array, int $depth = 1): array
     */
    static function keysUpperNestedArray(): \Closure
    {
        $closure = _Arr::__asClosure('keysUpperNestedArray');
        /** @var \Closure(mixed[] $array, int $depth = 1): array $closure */
        return $closure;
    }

    /**
     * @author laravel
     * Return the last element in an array passing a given truth test.
     * @template TKey
     * @template TValue
     * @template TLastDefault
     * @return \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TLastDefault|(\Closure(): TLastDefault) $default = null)
     */
    static function last(): \Closure
    {
        $closure = _Arr::__asClosure('last');
        /** @var \Closure(iterable<TKey, TValue> $array, (callable(TValue, TKey): bool)|null $callback = null, TLastDefault|(\Closure(): TLastDefault) $default = null) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Run a map over each of the items in the array.
     * @template TValue
     * @template TKey
     * @template TReturn
     * @return \Closure(array<TKey,TValue> $array, callable(TValue,TKey):TReturn $callback): array
     */
    static function map(): \Closure
    {
        $closure = _Arr::__asClosure('map');
        /** @var \Closure(array<TKey,TValue> $array, callable(TValue,TKey):TReturn $callback): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template TValue of mixed
     * @template TKey of int|string
     * @template TOffset of int
     * @return \Closure(array<TKey,TValue> $array, callable(TValue,TKey,TOffset):mixed $callback, mixed $filteringValue = null, bool $preserveKeys = false): array
     */
    static function mapFilter(): \Closure
    {
        $closure = _Arr::__asClosure('mapFilter');
        /** @var \Closure(array<TKey,TValue> $array, callable(TValue,TKey,TOffset):mixed $callback, mixed $filteringValue = null, bool $preserveKeys = false): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Run a map over each nested chunk of items.
     * @template TKey
     * @return \Closure(array<TKey, array> $array, callable(mixed...): TValue $callback): array
     */
    static function mapSpread(): \Closure
    {
        $closure = _Arr::__asClosure('mapSpread');
        /** @var \Closure(array<TKey, array> $array, callable(mixed...): TValue $callback): array $closure */
        return $closure;
    }

    /**
     * Run a grouping map over the items.
     * The callback should return an associative array with a single key/value pair.
     * @template TValue
     * @template TKey
     * @return \Closure(array<TKey,TValue> $array, callable $callback): array
     */
    static function mapToGroups(): \Closure
    {
        $closure = _Arr::__asClosure('mapToGroups');
        /** @var \Closure(array<TKey,TValue> $array, callable $callback): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Run an associative map over each of the items.
     * The callback should return an associative array with a single key/value pair.
     * @template TKey
     * @template TValue
     * @template TMapWithKeysKey of array-key
     * @return \Closure(array<TKey, TValue> $array, callable(TValue, TKey): array<TMapWithKeysKey, TMapWithKeysValue> $callback): array
     */
    static function mapWithKeys(): \Closure
    {
        $closure = _Arr::__asClosure('mapWithKeys');
        /** @var \Closure(array<TKey, TValue> $array, callable(TValue, TKey): array<TMapWithKeysKey, TMapWithKeysValue> $callback): array $closure */
        return $closure;
    }

    /**
     * @see /../../tests/Method/Arr/nestedMapTest.php
     * 
     * @author inilim
     * @return \Closure(mixed[] $array, int $depth, callable $callable): array
     */
    static function nestedMap(): \Closure
    {
        $closure = _Arr::__asClosure('nestedMap');
        /** @var \Closure(mixed[] $array, int $depth, callable $callable): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Get a subset of the items from the given array.
     * @return \Closure(array $array, $keys): array
     */
    static function only(): \Closure
    {
        $closure = _Arr::__asClosure('only');
        /** @var \Closure(array $array, $keys): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(array $array, (string|int)[]|string|int $keys, int $depth = 1): array
     */
    static function onlyNestedArray(): \Closure
    {
        $closure = _Arr::__asClosure('onlyNestedArray');
        /** @var \Closure(array $array, (string|int)[]|string|int $keys, int $depth = 1): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * 
     * @throws \Exception
     * @return \Closure(T $array, (string|int)[]|string|int $keys): T
     */
    static function onlyOrFail(): \Closure
    {
        $closure = _Arr::__asClosure('onlyOrFail');
        /** @var \Closure(T $array, (string|int)[]|string|int $keys): T $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * @author Inilim "Changed it a bit"
     * Partition the array into two arrays using the given callback.
     * @template TKey of array-key
     * @return \Closure(iterable<TKey, TValue> $array, callable(TValue, TKey): bool $callback): array
     */
    static function partition(): \Closure
    {
        $closure = _Arr::__asClosure('partition');
        /** @var \Closure(iterable<TKey, TValue> $array, callable(TValue, TKey): bool $callback): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Pluck an array of values from an array.
     * @return \Closure(iterable $array, string|array|int|null $value, $key = null): array
     */
    static function pluck(): \Closure
    {
        $closure = _Arr::__asClosure('pluck');
        /** @var \Closure(iterable $array, string|array|int|null $value, $key = null): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Push an item onto the beginning of an array.
     * @return \Closure(array $array, mixed $value, $key = null): array
     */
    static function prepend(): \Closure
    {
        $closure = _Arr::__asClosure('prepend');
        /** @var \Closure(array $array, mixed $value, $key = null): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Prepend the key names of an associative array.
     * @return \Closure(array $array, string $prependWith): array
     */
    static function prependKeysWith(): \Closure
    {
        $closure = _Arr::__asClosure('prependKeysWith');
        /** @var \Closure(array $array, string $prependWith): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Get a value from the array, and remove it.
     * @return \Closure(): \Closure
     */
    static function pull(): \Closure
    {
        $closure = _Arr::__asClosure('pull');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Convert the array into a query string.
     * @return \Closure(array $array): string
     */
    static function query(): \Closure
    {
        $closure = _Arr::__asClosure('query');
        /** @var \Closure(array $array): string $closure */
        return $closure;
    }

    /**
     * Get one or a specified number of random values from an array.
     * 
     * 
     * @throws \InvalidArgumentException
     * @template TValue
     * @template TKey
     * @return \Closure(array<TKey,TValue> $array, int|null $number = null, bool $preserveKeys = false)
     */
    static function random(): \Closure
    {
        $closure = _Arr::__asClosure('random');
        /** @var \Closure(array<TKey,TValue> $array, int|null $number = null, bool $preserveKeys = false) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Filter the array using the negation of the given callback.
     * @return \Closure(array $array, callable $callback): array
     */
    static function reject(): \Closure
    {
        $closure = _Arr::__asClosure('reject');
        /** @var \Closure(array $array, callable $callback): array $closure */
        return $closure;
    }

    /**
     * @return \Closure(): \Closure
     */
    static function renameDotKey(): \Closure
    {
        $closure = _Arr::__asClosure('renameDotKey');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * Renames key in array.
     * @return \Closure(): \CLosure
     */
    static function renameKey(): \Closure
    {
        $closure = _Arr::__asClosure('renameKey');
        /** @var \Closure(): \CLosure $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template V
     * @template K
     * @return \Closure(array<K,V> $array): array
     */
    static function resetKeysRecursive(): \Closure
    {
        $closure = _Arr::__asClosure('resetKeysRecursive');
        /** @var \Closure(array<K,V> $array): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * Select an array of values from an array.
     * @return \Closure(array $array, array|string $keys)
     */
    static function select(): \Closure
    {
        $closure = _Arr::__asClosure('select');
        /** @var \Closure(array $array, array|string $keys) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @todo check PR _set()
     * @author laravel
     * Set an array item to a given value using "dot" notation.
     * If no key is given to the method, the entire array will be replaced.
     * @return \Closure(): \Closure
     */
    static function set(): \Closure
    {
        $closure = _Arr::__asClosure('set');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @author inilim
     * set if null OR empty string OR empty array
     * @return \Closure(): \CLosure
     */
    static function setValueIfEmpty(): \Closure
    {
        $closure = _Arr::__asClosure('setValueIfEmpty');
        /** @var \Closure(): \CLosure $closure */
        return $closure;
    }

    /**
     * @author inilim
     * установить значение если значения по ключу нет
     * @return \Closure(): \Closure
     */
    static function setValueIfNotExists(): \Closure
    {
        $closure = _Arr::__asClosure('setValueIfNotExists');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @author inilim
     * установить значение если значение по ключу null
     * @return \Closure(): \Closure
     */
    static function setValueIfNull(): \Closure
    {
        $closure = _Arr::__asClosure('setValueIfNull');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * Shuffle the given array and _return the result.
     * @return \Closure(mixed[] $array, ?int $seed = null, bool $preserveKeys = true)
     */
    static function shuffle(): \Closure
    {
        $closure = _Arr::__asClosure('shuffle');
        /** @var \Closure(mixed[] $array, ?int $seed = null, bool $preserveKeys = true) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Get the first item in the collection, but only if exactly one item exists. Otherwise, throw an exception.
     * 
     * 
     * @throws \Exception
     * @return \Closure(array $array, ?callable $callback = null)
     */
    static function sole(): \Closure
    {
        $closure = _Arr::__asClosure('sole');
        /** @var \Closure(array $array, ?callable $callback = null) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * 
     * Determine if some items pass the given truth test.
     * @return \Closure(iterable $array, callable $callback): bool
     */
    static function some(): \Closure
    {
        $closure = _Arr::__asClosure('some');
        /** @var \Closure(iterable $array, callable $callback): bool $closure */
        return $closure;
    }

    /**
     * @template T of (mixed[]|object)[]
     * @return \Closure(T $arr, string $by, int $options = \SORT_REGULAR, bool $descending = false): array
     */
    static function sortBy(): \Closure
    {
        $closure = _Arr::__asClosure('sortBy');
        /** @var \Closure(T $arr, string $by, int $options = \SORT_REGULAR, bool $descending = false): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Recursively sort an array by keys and values.
     * @return \Closure(array $array, int $options = \SORT_REGULAR, bool $descending = false): array
     */
    static function sortRecursive(): \Closure
    {
        $closure = _Arr::__asClosure('sortRecursive');
        /** @var \Closure(array $array, int $options = \SORT_REGULAR, bool $descending = false): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Recursively sort an array by keys and values in descending order.
     * @return \Closure(array $array, int $options = \SORT_REGULAR): array
     */
    static function sortRecursiveDesc(): \Closure
    {
        $closure = _Arr::__asClosure('sortRecursiveDesc');
        /** @var \Closure(array $array, int $options = \SORT_REGULAR): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template V
     * @return \Closure(array<K,V> $array, int $chunks, bool $preserveKeys = false, bool $removeEmptyChunks = false): array
     */
    static function splitIntoChunks(): \Closure
    {
        $closure = _Arr::__asClosure('splitIntoChunks');
        /** @var \Closure(array<K,V> $array, int $chunks, bool $preserveKeys = false, bool $removeEmptyChunks = false): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * Get a string item from an array using "dot" notation.
     * @throws \InvalidArgumentException
     * @return \Closure(\ArrayAccess|array $array, string|int|null $key, ?string $default = null): string
     */
    static function string(): \Closure
    {
        $closure = _Arr::__asClosure('string');
        /** @var \Closure(\ArrayAccess|array $array, string|int|null $key, ?string $default = null): string $closure */
        return $closure;
    }

    /**
     * @author gigabites19 <https://github.com/gigabites19>
     * Swap places of items in an array.
     * @return \Closure(): \Closure
     */
    static function swap(): \Closure
    {
        $closure = _Arr::__asClosure('swap');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author laravel
     * 
     * Take the first or last {$limit} items from an array.
     * @template TArray
     * @return \Closure(TArray $array, int $limit): array
     */
    static function take(): \Closure
    {
        $closure = _Arr::__asClosure('take');
        /** @var \Closure(TArray $array, int $limit): array $closure */
        return $closure;
    }

    /**
     * @author nette/utils
     * Copies the elements of the $array array to the $object object and then returns it.
     * @template T of object
     * @return \Closure(iterable $array, T $object)
     */
    static function toObj(): \Closure
    {
        $closure = _Arr::__asClosure('toObj');
        /** @var \Closure(iterable $array, T $object) $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @todo check PR _undot()
     * Convert a flatten "dot" notation array into an expanded array.
     * @return \Closure($array): array
     */
    static function undot(): \Closure
    {
        $closure = _Arr::__asClosure('undot');
        /** @var \Closure($array): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @template TValue
     * @return \Closure(TValue[] $array): array
     */
    static function unique(): \Closure
    {
        $closure = _Arr::__asClosure('unique');
        /** @var \Closure(TValue[] $array): array $closure */
        return $closure;
    }

    /**
     * @deprecated use Lar::***
     * @author laravel
     * Return the default value of the given value.
     * @template TValue
     * @return \Closure(TValue|\Closure(TArgs): TValue $value, TArgs ...$args)
     */
    static function value(): \Closure
    {
        $closure = _Arr::__asClosure('value');
        /** @var \Closure(TValue|\Closure(TArgs): TValue $value, TArgs ...$args) $closure */
        return $closure;
    }

    /**
     * Return all the values of an array
     * @link https://php.net/manual/en/function.array-values.php
     * @template TValue
     * @return \Closure(array<int|string,TValue> $array): array
     */
    static function values(): \Closure
    {
        $closure = _Arr::__asClosure('values');
        /** @var \Closure(array<int|string,TValue> $array): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @psalm-import-type Return_walkRecursive from \TypeArr
     * @return \Closure(): \Closure
     */
    static function walkRecursive(): \Closure
    {
        $closure = _Arr::__asClosure('walkRecursive');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * Filter the array using the given callback. array_filter
     * @template TValue
     * @template TKey
     * @return \Closure(array<TKey,TValue> $array, callable(TValue,TKey) $callback, bool $preserveKeys = true): array
     */
    static function where(): \Closure
    {
        $closure = _Arr::__asClosure('where');
        /** @var \Closure(array<TKey,TValue> $array, callable(TValue,TKey) $callback, bool $preserveKeys = true): array $closure */
        return $closure;
    }

    /**
     * @deprecated use LarArr::***
     * @author Laravel
     * @author Inilim "Changed it a bit"
     * Filter items where the value is not null.
     * @template TValue
     * @template TKey
     * @return \Closure(array<TKey,TValue> $array, bool $preserveKeys = true)
     */
    static function whereNotNull(): \Closure
    {
        $closure = _Arr::__asClosure('whereNotNull');
        /** @var \Closure(array<TKey,TValue> $array, bool $preserveKeys = true) $closure */
        return $closure;
    }

    /**
     * If the given value is not an array, wrap it in one.
     * 
     * 
     * @author inilim
     * @template TKey of array-key = array-key
     * @return \Closure(array<TKey,TValue>|TValue $value): array
     */
    static function wrap(): \Closure
    {
        $closure = _Arr::__asClosure('wrap');
        /** @var \Closure(array<TKey,TValue>|TValue $value): array $closure */
        return $closure;
    }

}