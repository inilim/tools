<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Data as _Data;

/**
 * Generated typed closure accessors for \Inilim\Tool\Data.
 */
final class Data
{
    /**
     * @return \Closure()
     */
    static function URLProtocolsAsArray(): \Closure
    {
        $closure = _Data::__asClosure('URLProtocolsAsArray');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure(): \Closure
     */
    static function URLProtocolsAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('URLProtocolsAsClosure');
        /** @var \Closure(): \Closure $closure */
        return $closure;
    }

    /**
     * @return \Closure(): \Generator
     */
    static function URLProtocolsAsGenerator(): \Closure
    {
        $closure = _Data::__asClosure('URLProtocolsAsGenerator');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $separator = ''): string
     */
    static function URLProtocolsAsString(): \Closure
    {
        $closure = _Data::__asClosure('URLProtocolsAsString');
        /** @var \Closure(string $separator = ''): string $closure */
        return $closure;
    }

    /**
     * @author https://github.com/shipfastlabs/agent-detector/
     * @author vercel/detect-agent
     * @author https://github.com/pulumi/pulumi/blob/7db25a5b6c31ba4ddca523d8761c7153ca38c3e4/pkg/cmd/pulumi/metadata/metadata.go
     * 
     * @author inilim
     * @return \Closure(): \Generator
     */
    static function agentsEnvVars(): \Closure
    {
        $closure = _Data::__asClosure('agentsEnvVars');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @ext mbstring
     * @return \Closure(): \Closure():string[]
     */
    static function arabicAlphabetAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('arabicAlphabetAsClosure');
        /** @var \Closure(): \Closure():string[] $closure */
        return $closure;
    }

    /**
     * [ 'А' => '%D0%90' ...]
     * @return \Closure(bool $upper = false)
     */
    static function cyrillicAlphabetAndUrlEncodeAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('cyrillicAlphabetAndUrlEncodeAsClosure');
        /** @var \Closure(bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @return \Closure(bool $upper = false)
     */
    static function cyrillicAlphabetAsArray(): \Closure
    {
        $closure = _Data::__asClosure('cyrillicAlphabetAsArray');
        /** @var \Closure(bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @return \Closure(bool $upper = false)
     */
    static function cyrillicAlphabetAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('cyrillicAlphabetAsClosure');
        /** @var \Closure(bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $separator = "", bool $upper = false)
     */
    static function cyrillicAlphabetAsString(): \Closure
    {
        $closure = _Data::__asClosure('cyrillicAlphabetAsString');
        /** @var \Closure(string $separator = "", bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @template TKey of 'COOKIE'|'ISO8601'|'RFC822'|'RFC850'|'RFC1036'|'RFC1123'|'RFC7231'|'RFC2822'|'RFC3339'|'RFC3339_EXTENDED'|'RSS'|'W3C'|'ISO8601_EXPANDED'|'SQL_FORMAT'
     * @return \Closure(): array
     */
    static function dateTimePatterns(): \Closure
    {
        $closure = _Data::__asClosure('dateTimePatterns');
        /** @var \Closure(): array $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @see https://raw.githubusercontent.com/jshttp/mime-db/master/db.json
     * 
     * @tags data
     * @return \Closure(string $extension): ?string
     */
    static function getMimeTypeByExt(): \Closure
    {
        $closure = _Data::__asClosure('getMimeTypeByExt');
        /** @var \Closure(string $extension): ?string $closure */
        return $closure;
    }

    /**
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsString()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsArray()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsClosure()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsGenerator()
     * @return \Closure(): string[]
     */
    static function htmlEntitiesAsArray(): \Closure
    {
        $closure = _Data::__asClosure('htmlEntitiesAsArray');
        /** @var \Closure(): string[] $closure */
        return $closure;
    }

    /**
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsString()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsArray()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsClosure()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsGenerator()
     * @return \Closure(): \Closure():string[]
     */
    static function htmlEntitiesAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('htmlEntitiesAsClosure');
        /** @var \Closure(): \Closure():string[] $closure */
        return $closure;
    }

    /**
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsString()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsArray()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsClosure()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsGenerator()
     * @return \Closure(): \Generator
     */
    static function htmlEntitiesAsGenerator(): \Closure
    {
        $closure = _Data::__asClosure('htmlEntitiesAsGenerator');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsString()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsArray()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsClosure()
     * @see \Inilim\Tool\Method\Data\htmlEntitiesAsGenerator()
     * @return \Closure(string $separator = ','): string
     */
    static function htmlEntitiesAsString(): \Closure
    {
        $closure = _Data::__asClosure('htmlEntitiesAsString');
        /** @var \Closure(string $separator = ','): string $closure */
        return $closure;
    }

    /**
     * @return \Closure(bool $upper = false)
     */
    static function latinAlphabetAsArray(): \Closure
    {
        $closure = _Data::__asClosure('latinAlphabetAsArray');
        /** @var \Closure(bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @return \Closure(bool $upper = false)
     */
    static function latinAlphabetAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('latinAlphabetAsClosure');
        /** @var \Closure(bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $separator = "", bool $upper = false)
     */
    static function latinAlphabetAsString(): \Closure
    {
        $closure = _Data::__asClosure('latinAlphabetAsString');
        /** @var \Closure(string $separator = "", bool $upper = false) $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function magicMethodsAsArray(): \Closure
    {
        $closure = _Data::__asClosure('magicMethodsAsArray');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function magicMethodsAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('magicMethodsAsClosure');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure(): \Generator
     */
    static function magicMethodsAsGenerator(): \Closure
    {
        $closure = _Data::__asClosure('magicMethodsAsGenerator');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $separator = '')
     */
    static function magicMethodsAsString(): \Closure
    {
        $closure = _Data::__asClosure('magicMethodsAsString');
        /** @var \Closure(string $separator = '') $closure */
        return $closure;
    }

    /**
     * @author inilim
     * @author guzzle/guzzle
     * @see https://raw.githubusercontent.com/jshttp/mime-db/master/db.json
     * 
     * extension => content-type
     * 
     * 
     * @tags generator,data
     * @return \Closure(): \Generator
     */
    static function mimeTypeAsGenerator(): \Closure
    {
        $closure = _Data::__asClosure('mimeTypeAsGenerator');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function numbersAsArray(): \Closure
    {
        $closure = _Data::__asClosure('numbersAsArray');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function numbersAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('numbersAsClosure');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $separator = '')
     */
    static function numbersAsString(): \Closure
    {
        $closure = _Data::__asClosure('numbersAsString');
        /** @var \Closure(string $separator = '') $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function numericEntitiesAsArray(): \Closure
    {
        $closure = _Data::__asClosure('numericEntitiesAsArray');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function numericEntitiesAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('numericEntitiesAsClosure');
        /** @var \Closure() $closure */
        return $closure;
    }

    /**
     * @return \Closure(): \Generator
     */
    static function numericEntitiesAsGenerator(): \Closure
    {
        $closure = _Data::__asClosure('numericEntitiesAsGenerator');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @return \Closure(string $separator = ',')
     */
    static function numericEntitiesAsString(): \Closure
    {
        $closure = _Data::__asClosure('numericEntitiesAsString');
        /** @var \Closure(string $separator = ',') $closure */
        return $closure;
    }

    /**
     * @see https://www.regular-expressions.info/refunicodescript.html
     * 
     * 147 position
     * 
     * @example 'latin' => '\p{Latin}';
     * @return \Closure(): \Generator
     */
    static function regexLang(): \Closure
    {
        $closure = _Data::__asClosure('regexLang');
        /** @var \Closure(): \Generator $closure */
        return $closure;
    }

    /**
     * @return \Closure()
     */
    static function symbolsAsClosure(): \Closure
    {
        $closure = _Data::__asClosure('symbolsAsClosure');
        /** @var \Closure() $closure */
        return $closure;
    }

}