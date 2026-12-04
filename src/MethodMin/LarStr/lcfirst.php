<?php

namespace Inilim\Tool\Method\LarStr;

function lcfirst($string){$first=\mb_substr($string,0,1,'UTF-8');return \mb_strtolower($first,'UTF-8').\mb_substr($string,1,null,'UTF-8');}