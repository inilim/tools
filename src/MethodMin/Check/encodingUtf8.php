<?php

declare(strict_types=1);namespace Inilim\Tool\Method\Check{function encodingUtf8(string $string):bool{$isValid=\preg_match('//u',$string)===1;if(false===$isValid){\Inilim\Tool\Method\PF\preg_error_clear_last();}return $isValid;}}namespace Inilim\Tool\Method\PF{if(!\Inilim\Tool\PF::__definedIfNot('preg_error_clear_last')){
    function preg_error_clear_last():void{if(\preg_last_error()===\PREG_NO_ERROR){return;}\preg_match('//','');}
    }}