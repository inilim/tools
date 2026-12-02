<?php

declare(strict_types=1);namespace Inilim\Tool\Method\Check;

function allBoolFalse($value):bool{if(!\is_iterable($value)){return false;}foreach($value as $entry){if(false!==$entry){return false;}}return true;}