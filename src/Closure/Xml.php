<?php

namespace Inilim\Tool\Closure;

use Inilim\Tool\Xml as _Xml;

/**
 * Generated typed closure accessors for \Inilim\Tool\Xml.
 */
final class Xml
{
    /**
     * @throws \DOMException
     * @return \Closure(\DOMNode $what, \DOMNode $where, bool $throw = false): ?\DOMNode
     */
    static function appendChild(): \Closure
    {
        $closure = _Xml::__asClosure('appendChild');
        /** @var \Closure(\DOMNode $what, \DOMNode $where, bool $throw = false): ?\DOMNode $closure */
        return $closure;
    }

    /**
     * @throws \DOMException
     * @return \Closure(string $qualifiedName, ?string $value = null, string $encoding = 'UTF-8', string $namespace = ''): \DOMElement
     */
    static function createEl(): \Closure
    {
        $closure = _Xml::__asClosure('createEl');
        /** @var \Closure(string $qualifiedName, ?string $value = null, string $encoding = 'UTF-8', string $namespace = ''): \DOMElement $closure */
        return $closure;
    }

    /**
     * @template Attrs of array<string,string>
     * @template ItemNodeNS of array{nodeName:string,nodeValue:?string,nodeType:int,prefix:string,localName:?string,namespaceURI:?string,isConnected:bool,ownerDocument:?class-string,parentNode:?class-string,parentElement:?class-string}
     * @template ItemNode of array{attributes:Attrs,nodeName:string,nodeValue:?string,nodeType:int,prefix:string,localName:?string,namespaceURI:?string,baseURI:?string,textContent:string,ownerDocument:?class-string,parentNode:?class-string,parentElement:?class-string,childNodes:array<ItemNode|ItemNodeNS>}
     * @return \Closure(\DOMNodeList|\DOMNode|\DOMNameSpaceNode $el): array
     */
    static function domToArray(): \Closure
    {
        $closure = _Xml::__asClosure('domToArray');
        /** @var \Closure(\DOMNodeList|\DOMNode|\DOMNameSpaceNode $el): array $closure */
        return $closure;
    }

    /**
     * @link https://php.net/manual/en/domdocument.load.php
     * 
     * @ext dom
     * @return \Closure(string $filename, int $options = 0): ?object
     */
    static function loadFile(): \Closure
    {
        $closure = _Xml::__asClosure('loadFile');
        /** @var \Closure(string $filename, int $options = 0): ?object $closure */
        return $closure;
    }

    /**
     * @return \Closure(object $node): bool
     */
    static function removeNode(): \Closure
    {
        $closure = _Xml::__asClosure('removeNode');
        /** @var \Closure(object $node): bool $closure */
        return $closure;
    }

    /**
     * @return \Closure(object $node): ?string
     */
    static function toHtml(): \Closure
    {
        $closure = _Xml::__asClosure('toHtml');
        /** @var \Closure(object $node): ?string $closure */
        return $closure;
    }

    /**
     * @return \Closure(\DOMNode $node, int $options = 0)
     */
    static function toXml(): \Closure
    {
        $closure = _Xml::__asClosure('toXml');
        /** @var \Closure(\DOMNode $node, int $options = 0) $closure */
        return $closure;
    }

    /**
     * @psalm-import-type Param_1_xpathQueryFromDoc from \TypeXml
     * @link https://php.net/manual/en/domxpath.query.php
     * @author inilim
     * @todo tests
     * @return \Closure(\DOMDocument $doc, string $expression, ?\DOMNode $contextNode = null, bool $registerNodeNS = true): ?array
     */
    static function xpathQueryFromDoc(): \Closure
    {
        $closure = _Xml::__asClosure('xpathQueryFromDoc');
        /** @var \Closure(\DOMDocument $doc, string $expression, ?\DOMNode $contextNode = null, bool $registerNodeNS = true): ?array $closure */
        return $closure;
    }

}