<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Path as _Path;

/**
 * Generated typed closure accessors for \Inilim\Tool\Path.
 */
final class Path
{
    /**
     * @todo tests
     * @author inilim
     * via Path::getVendorDirByPath()
     * @return \Closure(?string $path = null): ?string
     */
    static function getProjectDirByPath(): \Closure
    {
        $closure = _Path::__asClosure('getProjectDirByPath');
        /** @var \Closure(?string $path = null): ?string $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author inilim
     * via Path::getVendorDirUsingComposer()
     * @return \Closure(): ?string
     */
    static function getProjectDirUsingComposer(): \Closure
    {
        $closure = _Path::__asClosure('getProjectDirUsingComposer');
        /** @var \Closure(): ?string $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author inilim
     * @return \Closure(?string $path = null): ?string
     */
    static function getVendorDirByPath(): \Closure
    {
        $closure = _Path::__asClosure('getVendorDirByPath');
        /** @var \Closure(?string $path = null): ?string $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author inilim
     * @return \Closure(): ?string
     */
    static function getVendorDirUsingComposer(): \Closure
    {
        $closure = _Path::__asClosure('getVendorDirUsingComposer');
        /** @var \Closure(): ?string $closure */
        return $closure;
    }

    /**
     * @todo tests
     * @author inilim
     * @return \Closure(): ?string
     */
    static function getVendorDirUsingComposer_m2(): \Closure
    {
        $closure = _Path::__asClosure('getVendorDirUsingComposer_m2');
        /** @var \Closure(): ?string $closure */
        return $closure;
    }

    /**
     * @author Inilim
     * advanced pathinfo() function
     * @throws \Exception
     * @return \Closure(string $pathTo, bool $throw = true): array{ pathDir:string, nameDir:string, isFile:bool, isDir:bool, isLink:bool, ext:string, name:string, fullName:string, withoutExt:bool, emptyName:bool, fullPathTo:string }|null
     */
    static function info(): \Closure
    {
        $closure = _Path::__asClosure('info');
        /** @var \Closure(string $pathTo, bool $throw = true): array{ pathDir:string, nameDir:string, isFile:bool, isDir:bool, isLink:bool, ext:string, name:string, fullName:string, withoutExt:bool, emptyName:bool, fullPathTo:string }|null $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $path): string
     */
    static function normalize(): \Closure
    {
        $closure = _Path::__asClosure('normalize');
        /** @var \Closure(string $path): string $closure */
        return $closure;
    }

    /**
     * @deprecated use Path::normalize
     * @return \Closure(string $path): string
     */
    static function normalizePath(): \Closure
    {
        $closure = _Path::__asClosure('normalizePath');
        /** @var \Closure(string $path): string $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @return \Closure(string $path): ?string
     */
    static function realPath(): \Closure
    {
        $closure = _Path::__asClosure('realPath');
        /** @var \Closure(string $path): ?string $closure */
        return $closure;
    }

}