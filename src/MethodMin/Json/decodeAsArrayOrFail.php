<?php

declare(strict_types=1);namespace Inilim\Tool\Method\Json{function decodeAsArrayOrFail(string $json,int $flags=0,int $depth=512):array{$value=\Inilim\Tool\Method\Json\decode($json,true,$depth,$flags);if(\is_array($value)){return $value;}throw new \RuntimeException(\sprintf('Expected decoded JSON to be an array, got %s.',\gettype($value)));}if(!\Inilim\Tool\Json::__definedIfNot('decode')){
    function decode(string $v,?bool $associative=null,int $depth=512,int $flags=0){return \json_decode($v,$associative,$depth,$flags);}
    }}