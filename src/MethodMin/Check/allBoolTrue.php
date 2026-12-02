<?php

declare(strict_types=1);namespace Inilim\Tool\Method\Check;

function allBoolTrue($value):bool{if(!\is_iterable($value)){return false;}foreach($value as $entry){if(true!==$entry){return false;}}return true;}