<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Refl as _Refl;

/**
 * Generated typed closure accessors for \Inilim\Tool\Refl.
 */
final class Refl
{
    /**
     * @author Inilim
     * @template T of object
     * @return \Closure(T|class-string<T> $classOrObj, bool $throw = false)
     */
    static function _class(): \Closure
    {
        $closure = _Refl::__asClosure('_class');
        /** @var \Closure(T|class-string<T> $classOrObj, bool $throw = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(object|class-string|\ReflectionClass $classOrObjOrRef, bool $throw = false)
     */
    static function attrClass(): \Closure
    {
        $closure = _Refl::__asClosure('attrClass');
        /** @var \Closure(object|class-string|\ReflectionClass $classOrObjOrRef, bool $throw = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\ReflectionMethod $method)
     */
    static function attrMethod(): \Closure
    {
        $closure = _Refl::__asClosure('attrMethod');
        /** @var \Closure(\ReflectionMethod $method) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(\ReflectionProperty $prop)
     */
    static function attrProp(): \Closure
    {
        $closure = _Refl::__asClosure('attrProp');
        /** @var \Closure(\ReflectionProperty $prop) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of object
     * @return \Closure($objectOrClass, string $name, bool $throw = false)
     */
    static function getProp(): \Closure
    {
        $closure = _Refl::__asClosure('getProp');
        /** @var \Closure($objectOrClass, string $name, bool $throw = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(object|class-string|\ReflectionClass $classOrObjOrRef, string[] $exceptMethods = [], bool $throw = false, bool $exceptMagicMethods = false, bool $exceptPrivateMethods = false, bool $exceptProtectedMethods = false, bool $exceptPublicMethods = false, bool $exceptParentMethods = false)
     */
    static function methodsFromObjOrClass(): \Closure
    {
        $closure = _Refl::__asClosure('methodsFromObjOrClass');
        /** @var \Closure(object|class-string|\ReflectionClass $classOrObjOrRef, string[] $exceptMethods = [], bool $throw = false, bool $exceptMagicMethods = false, bool $exceptPrivateMethods = false, bool $exceptProtectedMethods = false, bool $exceptPublicMethods = false, bool $exceptParentMethods = false) $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @return \Closure(object|class-string|\ReflectionClass $classOrObjOrRef, string[] $exceptMethods = [], bool $throw = false, bool $exceptMagicMethods = false, bool $exceptPrivateMethods = false, bool $exceptProtectedMethods = false, bool $exceptPublicMethods = false, bool $exceptParentMethods = false): array
     */
    static function nameMethodsFromObjOrClass(): \Closure
    {
        $closure = _Refl::__asClosure('nameMethodsFromObjOrClass');
        /** @var \Closure(object|class-string|\ReflectionClass $classOrObjOrRef, string[] $exceptMethods = [], bool $throw = false, bool $exceptMagicMethods = false, bool $exceptPrivateMethods = false, bool $exceptProtectedMethods = false, bool $exceptPublicMethods = false, bool $exceptParentMethods = false): array $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * @template T of object
     * @return \Closure(T|class-string<T> $objectOrClass, string $name, $value, bool $throw = false): bool
     */
    static function setValueProp(): \Closure
    {
        $closure = _Refl::__asClosure('setValueProp');
        /** @var \Closure(T|class-string<T> $objectOrClass, string $name, $value, bool $throw = false): bool $closure */
        return $closure;
    }

}