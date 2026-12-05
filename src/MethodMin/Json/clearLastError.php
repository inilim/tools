<?php

declare(strict_types=1);namespace Inilim\Tool\Method\Json{function clearLastError():void{if(!\Inilim\Tool\Method\Json\hasError()){return;}\json_encode('');}if(!\Inilim\Tool\Json::__definedIfNot('hasError')){
    function hasError():bool{return \json_last_error()!==\JSON_ERROR_NONE;}
    }}