<?php

declare(strict_types=1);namespace Inilim\Tool\Method\Json{function decodeAsListOrFail(string $json,int $flags=0,int $depth=512):array{$value=\Inilim\Tool\Method\Json\decode($json,null,$depth,$flags);if(is_array($value)&&\Inilim\Tool\Method\PF\array_is_list($value)){return $value;}throw new \RuntimeException(\sprintf('Expected decoded JSON to be an array list, got %s.',\gettype($value)));}if(!\Inilim\Tool\Json::__definedIfNot('decode')){
    function decode(string $v,?bool $associative=null,int $depth=512,int $flags=0){return \json_decode($v,$associative,$depth,$flags);}
    }}namespace Inilim\Tool\Method\Check{if(!\Inilim\Tool\Check::__definedIfNot('php81')){
    function php81():bool{return \PHP_VERSION_ID>=80100?true:false;}
    }}namespace Inilim\Tool\Method\PF{if(!\Inilim\Tool\PF::__definedIfNot('array_is_list')){
    function array_is_list(array $array):bool{if(\Inilim\Tool\Method\Check\php81()){return \array_is_list($array);}if([]===$array||$array===\array_values($array)){return true;}$nextKey=-1;foreach($array as $k=>$v){if($k!==++$nextKey){return false;}}return true;}
    }}